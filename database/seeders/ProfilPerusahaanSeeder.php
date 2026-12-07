<?php

namespace Database\Seeders;

use App\Models\ProfilPerusahaan;
use Illuminate\Database\Seeder;

class ProfilPerusahaanSeeder extends Seeder
{
    public function run(): void
    {
        if (ProfilPerusahaan::exists()) {
            return;
        }

        ProfilPerusahaan::create([
            'nama' => 'Mie Ayam dan Bakso Al Hasra',
            'pengelola' => 'Yayasan Al Hasra',
            'alamat' => 'Bojong Sari, KM 24',
            'jam_operasional' => '08.00 - 17.00',
            'layanan' => 'Makan di tempat',
            'keunggulan' => 'Bakso buatan sendiri',
            'instagram' => 'yayasan_alhasra',
        ]);
    }
}
