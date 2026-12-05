<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use PDO;

class ImporAlkitab extends Command
{
    protected $signature = 'alkitab:impor
        {sumber : Folder berisi file .usfm, file .zip berisi USFM, atau file .ewb}
        {--versi= : Kode versi (bawaan: config alkitab.versi.kode)}';

    protected $description = 'Impor teks Alkitab dari USFM/ZIP atau file .ewb (aman dijalankan berulang)';

    private array $kitabSah = [];
    private array $urutanKodeEwb = [];

    private array $abaikan = [
        'id', 'ide', 'usfm', 'h', 'toc1', 'toc2', 'toc3', 'mt', 'mt1', 'mt2', 'mt3', 'mte',
        'ms', 'ms1', 'ms2', 'mr', 's', 's1', 's2', 's3', 's4', 'sr', 'r', 'rem', 'cl', 'cp',
        'cd', 'sp', 'b', 'ib', 'ip', 'im', 'imi', 'ipi', 'imq', 'ipq', 'ipr', 'iq', 'iq1',
        'iq2', 'imt', 'imt1', 'imt2', 'is', 'is1', 'is2', 'io', 'io1', 'io2', 'iot', 'ie',
        'periph', 'restore', 'sts', 'lit', 'tr', 'th', 'thr', 'tc', 'tcr',
    ];

    public function handle(): int
    {
        $versi = (string) ($this->option('versi') ?: config('alkitab.versi.kode'));

        foreach (array_merge(config('alkitab.pl'), config('alkitab.pb')) as $k) {
            $this->kitabSah[$k[1]] = $k[0];
            $this->urutanKodeEwb[] = $k[1];
        }

        $sumber = trim((string) $this->argument('sumber'), "\"'");

        if (is_file($sumber) && preg_match('/\.ewb$/i', $sumber)) {
            return $this->imporEwb($sumber, $versi);
        }

        $berkas = $this->bacaSumber($sumber);
        if ($berkas === null) {
            return self::FAILURE;
        }
        if (! $berkas) {
            $this->error('Tidak ada file .usfm atau .sfm yang ditemukan.');
            return self::FAILURE;
        }

        $kitabMasuk = [];
        $totalAyat = 0;

        foreach ($berkas as $isi) {
            $hasil = $this->urai($isi, $versi);
            if (! $hasil) {
                continue;
            }
            [$kode, $baris] = $hasil;
            if (! $baris) {
                continue;
            }

            $this->simpanKitab($versi, $kode, $baris);

            $kitabMasuk[$kode] = $this->kitabSah[$kode];
            $totalAyat += count($baris);
            $this->line(sprintf('  %-18s %5d ayat', $this->kitabSah[$kode], count($baris)));
        }

        $this->cetakRingkasan($versi, $kitabMasuk, $totalAyat);

        return self::SUCCESS;
    }

    private function imporEwb(string $path, string $versi): int
    {
        if (! extension_loaded('pdo_sqlite')) {
            $this->error('Ekstensi PHP pdo_sqlite tidak aktif.');
            return self::FAILURE;
        }
        if (! function_exists('zlib_decode')) {
            $this->error('Fungsi zlib_decode PHP tidak tersedia.');
            return self::FAILURE;
        }

        $pdo = new PDO('sqlite:' . $path, null, null, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);

        $streams = [];
        foreach ($pdo->query('SELECT rowid, stream FROM streams') as $r) {
            $raw = $r['stream'];
            if (! is_string($raw) || $raw === '') {
                continue;
            }
            $dec = @zlib_decode($raw);
            if ($dec === false) {
                $this->error('Gagal mendekode stream zlib pada rowid ' . $r['rowid']);
                return self::FAILURE;
            }
            $streams[(int) $r['rowid']] = $dec;
        }

        $stmtBooks = $pdo->query('SELECT rowid, name, book_info, verse_info FROM books ORDER BY rowid ASC');
        $kitabMasuk = [];
        $totalAyat = 0;

        foreach ($stmtBooks as $book) {
            $rowid = (int) $book['rowid'];
            $kode = $this->urutanKodeEwb[$rowid - 1] ?? null;
            if (! $kode || ! isset($this->kitabSah[$kode]) || ! isset($streams[$rowid])) {
                continue;
            }

            $txt = $streams[$rowid];
            $binfo = (string) ($book['book_info'] ?? '');
            $vinfo = (string) ($book['verse_info'] ?? '');
            $jumlahEntri = intdiv(strlen($vinfo), 8);
            if ($jumlahEntri === 0) {
                continue;
            }

            $chCounts = strlen($binfo) > 1 ? array_values(unpack('C*', substr($binfo, 1))) : [];
            if (array_sum($chCounts) !== $jumlahEntri) {
                $chCounts = [$jumlahEntri];
            }

            $starts = [];
            for ($i = 0; $i < $jumlahEntri; $i++) {
                $unpacked = unpack('V2', substr($vinfo, $i * 8, 8));
                $starts[] = ($unpacked[1] >> 10);
            }
            $starts[] = mb_strlen($txt, 'UTF-8');

            $baris = [];
            $cursor = 0;
            foreach ($chCounts as $chIdx => $vCount) {
                $pasal = $chIdx + 1;
                for ($v = 1; $v <= $vCount; $v++) {
                    if ($cursor >= $jumlahEntri) {
                        break;
                    }
                    $s = $starts[$cursor];
                    $e = $starts[$cursor + 1];
                    $rawSlice = mb_substr($txt, $s, max(0, $e - $s), 'UTF-8');
                    $nxtRaw = ($cursor + 1 < $jumlahEntri)
                        ? mb_substr($txt, $starts[$cursor + 1], max(0, $starts[$cursor + 2] - $starts[$cursor + 1]), 'UTF-8')
                        : '';

                    $teks = $this->bersihkanAyatEwb($rawSlice, $nxtRaw, $cursor === 0);
                    if ($teks !== '') {
                        $baris[] = [
                            'version' => $versi,
                            'book'    => $kode,
                            'chapter' => $pasal,
                            'verse'   => $v,
                            'text'    => $teks,
                        ];
                    }
                    $cursor++;
                }
            }

            if (! $baris) {
                continue;
            }

            $this->simpanKitab($versi, $kode, $baris);
            $kitabMasuk[$kode] = $this->kitabSah[$kode];
            $totalAyat += count($baris);
            $this->line(sprintf('  %-18s %5d ayat', $this->kitabSah[$kode], count($baris)));
        }

        $this->cetakRingkasan($versi, $kitabMasuk, $totalAyat);

        return self::SUCCESS;
    }

    private function bersihkanAyatEwb(string $raw, string $nxtRaw, bool $isFirstInBook): string
    {
        $t = ltrim($raw, " \t\r\n");
        if ($isFirstInBook && str_starts_with($t, '%K')) {
            $t = substr($t, 2);
        }
        if (str_starts_with($t, '.')) {
            $t = ltrim(substr($t, 1));
        }
        $t = preg_replace('/\s+/u', ' ', $t) ?? $t;
        $t = trim($t);

        if ($t !== '' && str_starts_with($nxtRaw, '.')) {
            $lastChar = mb_substr($t, -1, 1, 'UTF-8');
            if (! in_array($lastChar, ['.', '!', '?', '”', '"'], true)) {
                $t .= '.';
            }
        }

        return $t;
    }

    private function simpanKitab(string $versi, string $kode, array $baris): void
    {
        DB::transaction(function () use ($versi, $kode, $baris) {
            DB::table('bible_verses')->where('version', $versi)->where('book', $kode)->delete();
            foreach (array_chunk($baris, 400) as $potong) {
                DB::table('bible_verses')->insert($potong);
            }
        });
    }

    private function cetakRingkasan(string $versi, array $kitabMasuk, int $totalAyat): void
    {
        $this->newLine();
        $this->info('Selesai: ' . count($kitabMasuk) . ' kitab, ' . $totalAyat . ' ayat (versi ' . $versi . ').');

        $hilang = array_diff(array_values($this->kitabSah), array_values($kitabMasuk));
        if ($hilang) {
            $this->warn('Kitab yang belum ada di sumber: ' . implode(', ', $hilang));
        }
    }

    private function bacaSumber(string $sumber): ?array
    {
        $hasil = [];

        if (is_dir($sumber)) {
            $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($sumber, \FilesystemIterator::SKIP_DOTS));
            foreach ($it as $f) {
                if ($f->isFile() && preg_match('/\.(usfm|sfm)$/i', $f->getFilename())) {
                    $hasil[] = (string) file_get_contents($f->getPathname());
                }
            }
            return $hasil;
        }

        if (is_file($sumber) && preg_match('/\.zip$/i', $sumber)) {
            if (! class_exists(\ZipArchive::class)) {
                $this->error('Ekstensi zip PHP tidak tersedia. Ekstrak file zip ke sebuah folder, lalu jalankan ulang dengan nama folder itu.');
                return null;
            }
            $zip = new \ZipArchive();
            if ($zip->open($sumber) !== true) {
                $this->error('File zip tidak bisa dibuka.');
                return null;
            }
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $nama = (string) $zip->getNameIndex($i);
                if (preg_match('/\.(usfm|sfm)$/i', $nama)) {
                    $hasil[] = (string) $zip->getFromIndex($i);
                }
            }
            $zip->close();
            return $hasil;
        }

        $this->error("Sumber tidak ditemukan: $sumber");
        return null;
    }

    private function urai(string $isi, string $versi): ?array
    {
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', $isi) ?? $isi;

        if (! preg_match('/\\\\id\s+([A-Z0-9]{3})/', $isi, $m)) {
            return null;
        }
        $kode = $m[1];
        if (! isset($this->kitabSah[$kode])) {
            return null;
        }

        $isi = preg_replace('/\\\\(?:f|fe|x)\s.*?\\\\(?:f|fe|x)\*/s', '', $isi) ?? $isi;

        $rows = [];
        $bab = 0;
        $ayat = 0;
        $teks = '';
        $awalan = '';

        $simpan = function () use (&$rows, &$bab, &$ayat, &$teks, $versi, $kode) {
            $t = $this->rapikan($teks);
            if ($bab > 0 && $ayat > 0 && $t !== '') {
                $kunci = $bab . ':' . $ayat;
                if (isset($rows[$kunci])) {
                    $rows[$kunci]['text'] .= ' ' . $t;
                } else {
                    $rows[$kunci] = ['version' => $versi, 'book' => $kode, 'chapter' => $bab, 'verse' => $ayat, 'text' => $t];
                }
            }
            $teks = '';
        };

        $proses = function (string $potong) use (&$ayat, &$teks, &$awalan, $simpan) {
            $bagian = preg_split('/\\\\v\s+(\d+)[a-z]?(?:\s*[-,]\s*\d+[a-z]?)*\s*/i', $potong, -1, PREG_SPLIT_DELIM_CAPTURE);
            $teks .= ' ' . $bagian[0];
            for ($i = 1; $i < count($bagian); $i += 2) {
                $simpan();
                $ayat = (int) $bagian[$i];
                $teks = ($awalan !== '' ? $awalan . ' ' : '') . ($bagian[$i + 1] ?? '');
                $awalan = '';
            }
        };

        foreach (preg_split('/\R/u', $isi) as $baris) {
            $baris = trim($baris);
            if ($baris === '') {
                continue;
            }
            if ($baris[0] !== '\\') {
                $proses($baris);
                continue;
            }
            if (! preg_match('/^\\\\([A-Za-z0-9]+)\*?\s*(.*)$/u', $baris, $mm)) {
                continue;
            }

            $tanda = strtolower($mm[1]);
            $sisa = $mm[2];

            if ($tanda === 'c') {
                $simpan();
                $bab = (int) $sisa;
                $ayat = 0;
                $awalan = '';
                continue;
            }
            if ($tanda === 'v') {
                $proses($baris);
                continue;
            }
            if ($tanda === 'd') {
                $awalan = $this->rapikan($sisa);
                continue;
            }
            if (in_array($tanda, $this->abaikan, true)) {
                continue;
            }
            $proses($sisa);
        }
        $simpan();

        return [$kode, array_values($rows)];
    }

    private function rapikan(string $t): string
    {
        $t = preg_replace('/\\\\\+?w\s+([^|\\\\]*)(?:\|[^\\\\]*)?\\\\\+?w\*/u', '$1', $t) ?? $t;
        $t = preg_replace('/\\\\\+?[A-Za-z]+\d*\*?/u', '', $t) ?? $t;
        $t = str_replace(['~', '//'], ' ', $t);
        $t = preg_replace('/\s+/u', ' ', $t) ?? $t;
        return trim($t);
    }
}