<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'nama' => 'Bakso Keju',
                'kategori' => 'Bakso',
                'deskripsi' => 'Bakso dengan isian keju di dalamnya, disajikan dengan kuah hangat.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'bakso-keju.jpg',
            ],
            [
                'nama' => 'Bakso Urat',
                'kategori' => 'Bakso',
                'deskripsi' => 'Bakso dengan tekstur urat yang kenyal, disajikan dengan kuah hangat.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'bakso-urat.jpg',
            ],
            [
                'nama' => 'Bakso Mercon',
                'kategori' => 'Bakso',
                'deskripsi' => 'Bakso isi cabai untuk kamu yang suka pedas, disajikan dengan kuah hangat.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'bakso-mercon.jpg',
            ],
            [
                'nama' => 'Bakso Biasa',
                'kategori' => 'Bakso',
                'deskripsi' => 'Bakso original dengan kuah hangat, pilihan paling terjangkau.',
                'harga' => 13000,
                'porsi' => '1 mangkok',
                'gambar' => 'bakso-biasa.jpg',
            ],
            [
                'nama' => 'Mie Ayam',
                'kategori' => 'Mie Ayam',
                'deskripsi' => 'Mie dengan topping ayam berbumbu.',
                'harga' => 13000,
                'porsi' => '1 mangkok',
                'gambar' => 'mie-ayam.jpg',
            ],
            [
                'nama' => 'Mie Ayam Bakso',
                'kategori' => 'Mie Ayam',
                'deskripsi' => 'Mie ayam dengan tambahan bakso.',
                'harga' => 15000,
                'porsi' => '1 mangkok',
                'gambar' => 'mie-ayam-bakso.jpg',
            ],
            [
                'nama' => 'Mie Ayam Bakso Gede Keju',
                'kategori' => 'Mie Ayam',
                'deskripsi' => 'Mie ayam dengan bakso ukuran besar isi keju.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'mie-ayam-bakso-gede-keju.jpg',
            ],
            [
                'nama' => 'Mie Ayam Bakso Gede Mercon',
                'kategori' => 'Mie Ayam',
                'deskripsi' => 'Mie ayam dengan bakso ukuran besar isi cabai yang pedas.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'mie-ayam-bakso-gede-mercon.jpg',
            ],
            [
                'nama' => 'Mie Ayam Bakso Gede Urat',
                'kategori' => 'Mie Ayam',
                'deskripsi' => 'Mie ayam dengan bakso urat ukuran besar yang kenyal.',
                'harga' => 17000,
                'porsi' => '1 mangkok',
                'gambar' => 'mie-ayam-bakso-gede-urat.jpg',
            ],
            [
                'nama' => 'Es Teh',
                'kategori' => 'Minuman',
                'deskripsi' => 'Es teh dingin yang menyegarkan, cocok menemani bakso dan mie ayam.',
                'harga' => 5000,
                'porsi' => '1 gelas',
                'gambar' => 'es-teh.jpg',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu + ['status' => 'tersedia']);
        }
    }
}
