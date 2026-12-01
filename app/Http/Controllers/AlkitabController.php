<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class AlkitabController extends Controller
{
    private function daftar(): array
    {
        return array_merge(config('alkitab.pl'), config('alkitab.pb'));
    }

    public function index()
    {
        $versi = config('alkitab.versi');

        return view('public.alkitab', [
            'versi'    => $versi,
            'pl'       => config('alkitab.pl'),
            'pb'       => config('alkitab.pb'),
            'tersedia' => DB::table('bible_verses')->where('version', $versi['kode'])->exists(),
        ]);
    }

    public function baca(string $kitab, int $pasal)
    {
        $daftar = $this->daftar();

        $idx = null;
        foreach ($daftar as $i => $k) {
            if ($k[1] === $kitab) {
                $idx = $i;
                break;
            }
        }
        abort_if($idx === null, 404);

        [$nama, $kode, $jumlah] = $daftar[$idx];
        abort_if($pasal < 1 || $pasal > $jumlah, 404);

        $versi = config('alkitab.versi');

        $ayat = DB::table('bible_verses')
            ->where('version', $versi['kode'])
            ->where('book', $kode)
            ->where('chapter', $pasal)
            ->orderBy('verse')
            ->get(['verse', 'text']);

        $prev = null;
        $next = null;
        if ($pasal > 1) {
            $prev = [$kode, $pasal - 1, $nama . ' ' . ($pasal - 1)];
        } elseif ($idx > 0) {
            $p = $daftar[$idx - 1];
            $prev = [$p[1], $p[2], $p[0] . ' ' . $p[2]];
        }
        if ($pasal < $jumlah) {
            $next = [$kode, $pasal + 1, $nama . ' ' . ($pasal + 1)];
        } elseif ($idx < count($daftar) - 1) {
            $n = $daftar[$idx + 1];
            $next = [$n[1], 1, $n[0] . ' 1'];
        }

        return view('public.alkitab-baca', compact('versi', 'nama', 'kode', 'pasal', 'jumlah', 'ayat', 'prev', 'next'));
    }
}