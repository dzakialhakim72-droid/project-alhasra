<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;

class ProfileController extends Controller
{
    public function index()
    {
        // Data diambil dari tabel profil_perusahaans (diatur lewat halaman admin).
        // Jika tabel masih kosong, dipakai data bawaan seperti sebelumnya.
        $data = ProfilPerusahaan::first();

        $profil = $data ? [
            'nama' => $data->nama,
            'pengelola' => $data->pengelola,
            'alamat' => $data->alamat,
            'jam_operasional' => $data->jam_operasional,
            'layanan' => $data->layanan,
            'keunggulan' => $data->keunggulan,
            'instagram' => $data->instagram,
        ] : [
            'nama' => 'Mie Ayam dan Bakso Al Hasra',
            'pengelola' => 'Yayasan Al Hasra',
            'alamat' => 'Bojong Sari, KM 24',
            'jam_operasional' => '08.00 - 17.00',
            'layanan' => 'Makan di tempat',
            'keunggulan' => 'Bakso buatan sendiri',
            'instagram' => 'yayasan_alhasra',
        ];

        return view('page.profile', compact('profil'));
    }
}
