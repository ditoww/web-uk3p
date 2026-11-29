<?php

namespace App\Console\Commands;

use App\Models\Content;
use Illuminate\Console\Command;

class ImporPengurus extends Command
{
    protected $signature = 'konten:impor-pengurus';

    protected $description = 'Impor daftar pengurus UKKKP ke Struktur Pengurus (aman dijalankan berulang)';

    public function handle(): int
    {
        $data = require database_path('data/pengurus.php');

        $urutan = 10;
        $baru = 0;
        $lewat = 0;

        foreach ($data as $divisi => $orang) {
            foreach ($orang as [$nama, $jabatan]) {
                $sudahAda = Content::where('section', 'profil_pengurus')
                    ->where('title', $nama)
                    ->where('body', $divisi)
                    ->exists();

                if ($sudahAda) {
                    $lewat++;
                } else {
                    Content::create([
                        'section'      => 'profil_pengurus',
                        'title'        => $nama,
                        'subtitle'     => $jabatan,
                        'body'         => $divisi,
                        'sort_order'   => $urutan,
                        'is_published' => true,
                    ]);
                    $baru++;
                }
                $urutan += 10;
            }
        }

        $this->info("Selesai: {$baru} ditambahkan, {$lewat} dilewati (sudah ada).");

        return self::SUCCESS;
    }
}