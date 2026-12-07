<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Support\PesanValidasi;
use App\Support\UploadGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    private const ATRIBUT = [
        'judul' => 'Judul',
        'ringkasan' => 'Ringkasan',
        'isi' => 'Isi artikel',
        'gambar' => 'Gambar',
        'status' => 'Status',
    ];

    public function index()
    {
        $artikels = Artikel::latest('id')->get();

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.form', [
            'artikel' => new Artikel(['status' => 'terbit']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), PesanValidasi::umum(), self::ATRIBUT);

        $data['slug'] = $this->buatSlug($data['judul']);
        if ($request->hasFile('gambar')) {
            $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'artikel');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.form', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules(), PesanValidasi::umum(), self::ATRIBUT);

        if ($data['judul'] !== $artikel->judul) {
            $data['slug'] = $this->buatSlug($data['judul'], $artikel->id);
        }

        if ($request->hasFile('gambar')) {
            UploadGambar::hapus($artikel->gambar, 'artikel');
            $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diubah.');
    }

    public function destroy(Artikel $artikel)
    {
        UploadGambar::hapus($artikel->gambar, 'artikel');
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'ringkasan' => ['nullable', 'string', 'max:500'],
            'isi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:terbit,draft'],
        ];
    }

    private function buatSlug(string $judul, ?int $abaikanId = null): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 2;

        while (Artikel::where('slug', $slug)
            ->when($abaikanId, fn ($q) => $q->where('id', '!=', $abaikanId))
            ->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }
}
