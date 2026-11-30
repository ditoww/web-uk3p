<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Support\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class PublicController extends Controller
{
    private bool $gagal = false;

    public function home()
    {
        return view('public.home', [
            'judul'  => Setting::get('home_title', 'Selamat Datang di UKKKP UNESA'),
            'intro'  => Setting::get('home_intro', ''),
            'pilar'  => Content::section('beranda_pilar')->tampil()->get(),
            'jadwal' => Content::section('beranda_jadwal')->tampil()->get(),
        ]);
    }

    public function profil()
    {
        return view('public.profil', [
            'tentang'  => Setting::get('profil_tentang', ''),
            'sejarah'  => Setting::get('profil_sejarah', ''),
            'visi'     => Setting::get('profil_visi', ''),
            'misi'     => Setting::get('profil_misi', ''),
            'pengurus' => Content::section('profil_pengurus')->tampil()->get(),
        ]);
    }

    public function kegiatan()
    {
        return view('public.kegiatan', [
            'kegiatan' => Content::section('kegiatan')->tampil()->get(),
        ]);
    }

    public function kontak()
    {
        $alamat = (string) Setting::get('kontak_alamat', '');
        $bersih = $this->bersihkanAlamat($alamat);
        $geo = $alamat !== '' ? $this->cariLokasi($alamat, $bersih) : null;

        return view('public.kontak', [
            'alamat'     => $alamat,
            'alamatPeta' => $bersih,
            'koordinat'  => $geo['koor'] ?? null,
            'tepat'      => $geo['tepat'] ?? false,
            'kontak'     => Content::section('kontak_item')->tampil()->get(),
        ]);
    }

    public function pengurus(int $id)
    {
        $p = Content::section('profil_pengurus')->where('is_published', true)->findOrFail($id);

        $lain = Content::section('profil_pengurus')->tampil()
            ->where('body', $p->body)
            ->where('id', '!=', $p->id)
            ->limit(12)
            ->get();

        return view('public.pengurus', ['p' => $p, 'lain' => $lain]);
    }

    // ---------- lokasi dari alamat ----------

    private function bersihkanAlamat(string $teks): string
    {
        $teks = preg_replace('~https?://\S+~i', ' ', $teks) ?? $teks;
        $teks = preg_replace('/\s*[\r\n]+\s*/', ', ', trim($teks)) ?? $teks;
        $teks = preg_replace('/\s{2,}/', ' ', $teks) ?? $teks;
        $teks = preg_replace('/(,\s*){2,}/', ', ', $teks) ?? $teks;
        return trim($teks, " ,");
    }

    private function cariLokasi(string $mentah, string $bersih): ?array
    {
        $hash = md5($mentah);

        // Sudah pernah dicari untuk alamat yang sama
        if (Setting::get('kontak_geo_hash') === $hash) {
            $v = (string) Setting::get('kontak_geo', 'none');
            if ($v !== 'none' && str_contains($v, '|')) {
                [$jenis, $koor] = explode('|', $v, 2);
                return ['koor' => $koor, 'tepat' => $jenis === 'tepat'];
            }
            return null;
        }

        // Gagal karena jaringan baru-baru ini: jangan coba terus di setiap kunjungan
        if (Cache::has('geo_gagal_' . $hash)) {
            return null;
        }

        $this->gagal = false;
        $hasil = null;

        if ($k = $this->koordinatDariTautan($mentah)) {
            $hasil = ['koor' => $k, 'tepat' => true];
        } elseif ($bersih !== '' && ($k = $this->koordinatDariTeks($bersih))) {
            $hasil = ['koor' => $k, 'tepat' => false];
        }

        if ($hasil) {
            Setting::put('kontak_geo_hash', $hash);
            Setting::put('kontak_geo', ($hasil['tepat'] ? 'tepat' : 'kira') . '|' . $hasil['koor']);
            return $hasil;
        }

        if ($this->gagal) {
            Cache::put('geo_gagal_' . $hash, true, 600);
        } else {
            Setting::put('kontak_geo_hash', $hash);
            Setting::put('kontak_geo', 'none');
        }

        return null;
    }

    /** Ambil koordinat dari tautan Google Maps yang ada di alamat (hanya host Google yang diikuti). */
    private function koordinatDariTautan(string $teks): ?string
    {
        if (! preg_match_all('~https?://[^\s<>"\']+~i', $teks, $m)) {
            return null;
        }

        foreach ($m[0] as $url) {
            $url = rtrim($url, '.,;)');
            $host = strtolower((string) parse_url($url, PHP_URL_HOST));
            if (! in_array($host, ['maps.app.goo.gl', 'goo.gl', 'www.google.com', 'google.com', 'maps.google.com'], true)) {
                continue;
            }

            if ($k = $this->ambilKoordinat($url)) {
                return $k;
            }

            try {
                $res = Http::timeout(6)
                    ->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; UKKKP-UNESA-Website/1.0)'])
                    ->withOptions(['allow_redirects' => ['max' => 6, 'track_redirects' => true, 'strict' => false]])
                    ->get($url);
            } catch (\Throwable $e) {
                $this->gagal = true;
                return null;
            }

            $riwayat = $res->toPsrResponse()->getHeader('X-Guzzle-Redirect-History');
            foreach ($riwayat as $r) {
                if ($k = $this->ambilKoordinat($r)) {
                    return $k;
                }
            }
            if ($k = $this->ambilKoordinat((string) $res->body())) {
                return $k;
            }
        }

        return null;
    }

    private function ambilKoordinat(string $s): ?string
    {
        $s = urldecode(urldecode($s));
        $pola = [
            '/!3d(-?\d{1,3}\.\d+)!4d(-?\d{1,3}\.\d+)/',
            '/@(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|query|ll|center)=(-?\d{1,3}\.\d+),(-?\d{1,3}\.\d+)/i',
        ];
        foreach ($pola as $p) {
            if (preg_match($p, $s, $mm)) {
                $lat = (float) $mm[1];
                $lng = (float) $mm[2];
                if (abs($lat) <= 90 && abs($lng) <= 180) {
                    return number_format($lat, 7, '.', '') . ',' . number_format($lng, 7, '.', '');
                }
            }
        }
        return null;
    }

    /** Perkiraan lokasi dari alamat tertulis lewat OpenStreetMap (hasil disimpan, tidak diulang). */
    private function koordinatDariTeks(string $alamat): ?string
    {
        $varian = array_values(array_unique(array_filter([
            $alamat,
            preg_replace('/\bNo\.?\s*\d+[A-Za-z]?\b,?\s*/i', '', $alamat),
        ])));

        foreach ($varian as $i => $q) {
            if ($i > 0) {
                usleep(1100000);
            }
            try {
                $res = Http::timeout(6)
                    ->withHeaders(['User-Agent' => 'UKKKP-UNESA-Website/1.0 (https://uk3punesa.com)'])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $q, 'format' => 'jsonv2', 'limit' => 1, 'countrycodes' => 'id',
                    ]);
            } catch (\Throwable $e) {
                $this->gagal = true;
                return null;
            }

            if (! $res->successful()) {
                $this->gagal = true;
                return null;
            }

            $d = $res->json();
            if (! empty($d[0]['lat']) && ! empty($d[0]['lon'])) {
                return number_format((float) $d[0]['lat'], 7, '.', '') . ',' . number_format((float) $d[0]['lon'], 7, '.', '');
            }
        }

        return null;
    }
}