<?php

namespace Database\Seeders;

use App\Models\Galeri;
use Illuminate\Database\Seeder;

class GaleriSeeder extends Seeder
{
    /** Data awal galeri memakai foto yang sudah ada di public/images/galeri. */
    public function run(): void
    {
        $data = [
            ['judul' => 'Kedai Al Hasra', 'keterangan' => 'Suasana kedai kami.', 'gambar' => 'kedai.jpg'],
            ['judul' => 'Bakso Keju', 'keterangan' => 'Bakso isi keju favorit pelanggan.', 'gambar' => 'bakso-keju.jpg'],
            ['judul' => 'Mie Ayam Bakso', 'keterangan' => 'Mie ayam dengan tambahan bakso.', 'gambar' => 'mie-ayam-bakso.jpg'],
            ['judul' => 'Es Teh', 'keterangan' => 'Es teh dingin penyegar.', 'gambar' => 'es-teh.jpg'],
        ];

        foreach ($data as $item) {
            Galeri::firstOrCreate(['gambar' => $item['gambar']], $item);
        }
    }
}
