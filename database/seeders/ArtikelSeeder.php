<?php

namespace Database\Seeders;

use App\Models\Artikel;
use Illuminate\Database\Seeder;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        $artikels = [
            [
                'judul' => 'Bakso Buatan Sendiri, Kenyal dan Segar',
                'slug' => 'bakso-buatan-sendiri-kenyal-dan-segar',
                'ringkasan' => 'Setiap hari kami membuat bakso sendiri agar rasanya selalu segar.',
                'isi' => "Di Mie Ayam dan Bakso Al Hasra, semua bakso dibuat sendiri setiap hari.\n\nKami memilih bahan yang segar supaya tekstur bakso tetap kenyal dan rasanya gurih. Tersedia pilihan bakso keju, bakso urat, bakso mercon, dan bakso biasa.",
            ],
            [
                'judul' => 'Pilihan Menu Mie Ayam untuk Semua Selera',
                'slug' => 'pilihan-menu-mie-ayam-untuk-semua-selera',
                'ringkasan' => 'Dari mie ayam biasa sampai mie ayam bakso gede, semuanya ada.',
                'isi' => "Selain bakso, kami menyajikan mie ayam dengan berbagai pilihan.\n\nMulai dari mie ayam biasa, mie ayam bakso, hingga mie ayam bakso gede isi keju, mercon, atau urat. Cocok dinikmati bersama es teh dingin.",
            ],
            [
                'judul' => 'Kunjungi Kami di Bojong Sari KM 24',
                'slug' => 'kunjungi-kami-di-bojong-sari-km-24',
                'ringkasan' => 'Buka setiap hari pukul 08.00 sampai 17.00, makan di tempat.',
                'isi' => "Kedai kami berada di Bojong Sari, KM 24.\n\nKami buka pukul 08.00 sampai 17.00 dan melayani makan di tempat. Ikuti Instagram @yayasan_alhasra untuk info terbaru.",
            ],
        ];

        foreach ($artikels as $artikel) {
            Artikel::firstOrCreate(['slug' => $artikel['slug']], $artikel + ['status' => 'terbit']);
        }
    }
}
