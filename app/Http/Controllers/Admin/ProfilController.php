<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use App\Support\PesanValidasi;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    private const ATRIBUT = [
        'nama' => 'Nama usaha',
        'pengelola' => 'Pengelola',
        'alamat' => 'Alamat',
        'jam_operasional' => 'Jam operasional',
        'layanan' => 'Layanan',
        'keunggulan' => 'Keunggulan',
        'instagram' => 'Instagram',
    ];

    public function edit()
    {
        $profil = ProfilPerusahaan::first() ?? new ProfilPerusahaan([
            'nama' => 'Mie Ayam dan Bakso Al Hasra',
            'pengelola' => 'Yayasan Al Hasra',
            'alamat' => 'Bojong Sari, KM 24',
            'jam_operasional' => '08.00 - 17.00',
            'layanan' => 'Makan di tempat',
            'keunggulan' => 'Bakso buatan sendiri',
            'instagram' => 'yayasan_alhasra',
        ]);

        return view('admin.profil.form', compact('profil'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'pengelola' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string', 'max:255'],
            'jam_operasional' => ['required', 'string', 'max:255'],
            'layanan' => ['required', 'string', 'max:255'],
            'keunggulan' => ['required', 'string', 'max:255'],
            'instagram' => ['required', 'string', 'max:100'],
        ], PesanValidasi::umum(), self::ATRIBUT);

        $data['instagram'] = ltrim($data['instagram'], '@');

        $profil = ProfilPerusahaan::first();
        if ($profil) {
            $profil->update($data);
        } else {
            ProfilPerusahaan::create($data);
        }

        return redirect()->route('admin.profil.edit')->with('success', 'Profil perusahaan berhasil disimpan.');
    }
}
