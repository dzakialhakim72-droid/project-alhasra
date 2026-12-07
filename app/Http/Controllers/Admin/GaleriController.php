<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Support\PesanValidasi;
use App\Support\UploadGambar;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    private const ATRIBUT = [
        'judul' => 'Judul',
        'keterangan' => 'Keterangan',
        'gambar' => 'Gambar',
    ];

    public function index()
    {
        $galeris = Galeri::latest('id')->get();

        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        return view('admin.galeri.form', ['galeri' => new Galeri()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), PesanValidasi::umum(), self::ATRIBUT);

        $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'galeri');
        Galeri::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri)
    {
        return view('admin.galeri.form', compact('galeri'));
    }

    public function update(Request $request, Galeri $galeri)
    {
        $data = $request->validate($this->rules(false), PesanValidasi::umum(), self::ATRIBUT);

        if ($request->hasFile('gambar')) {
            UploadGambar::hapus($galeri->gambar, 'galeri');
            $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'galeri');
        } else {
            unset($data['gambar']);
        }

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Galeri $galeri)
    {
        UploadGambar::hapus($galeri->gambar, 'galeri');
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
