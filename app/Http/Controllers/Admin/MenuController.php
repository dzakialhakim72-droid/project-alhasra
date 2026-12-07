<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Support\PesanValidasi;
use App\Support\UploadGambar;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    private const KATEGORI = ['Bakso', 'Mie Ayam', 'Minuman'];

    private const ATRIBUT = [
        'nama' => 'Nama menu',
        'kategori' => 'Kategori',
        'deskripsi' => 'Deskripsi',
        'harga' => 'Harga',
        'porsi' => 'Porsi',
        'gambar' => 'Gambar',
        'status' => 'Status',
    ];

    public function index()
    {
        $menus = Menu::orderBy('id')->get();

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        return view('admin.menu.form', [
            'menu' => new Menu(['status' => 'tersedia']),
            'kategoriList' => self::KATEGORI,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), PesanValidasi::umum(), self::ATRIBUT);

        $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'menu');
        Menu::create($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menu.form', [
            'menu' => $menu,
            'kategoriList' => self::KATEGORI,
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->rules(false), PesanValidasi::umum(), self::ATRIBUT);

        if ($request->hasFile('gambar')) {
            UploadGambar::hapus($menu->gambar, 'menu');
            $data['gambar'] = UploadGambar::simpan($request->file('gambar'), 'menu');
        } else {
            unset($data['gambar']);
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil diubah.');
    }

    public function destroy(Menu $menu)
    {
        UploadGambar::hapus($menu->gambar, 'menu');
        $menu->delete();

        return redirect()->route('admin.menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    /** Report PDF (DomPDF) dari data menu. */
    public function laporan()
    {
        $menus = Menu::orderBy('kategori')->orderBy('id')->get();

        // Sematkan foto langsung ke PDF (base64) agar pasti tampil di DomPDF
        foreach ($menus as $menu) {
            $menu->foto_uri = $this->fotoDataUri($menu->gambar);
        }

        $pdf = Pdf::loadView('admin.menu.laporan', [
            'menus' => $menus,
            'tanggal' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('laporan-menu.pdf');
    }

    /**
     * Ubah file gambar menu menjadi data URI kecil (maks. 160px) untuk PDF.
     * DomPDF tidak mendukung WebP, jadi semua gambar dikonversi ke JPEG lewat GD.
     */
    private function fotoDataUri(?string $nama): ?string
    {
        if (! $nama) {
            return null;
        }

        $path = public_path('images/menu/' . $nama);
        if (! is_file($path)) {
            return null;
        }

        $isi = file_get_contents($path);

        if (function_exists('imagecreatefromstring')) {
            $src = @imagecreatefromstring($isi);
            if ($src !== false) {
                $lebar = imagesx($src);
                $tinggi = imagesy($src);
                $skala = min(1, 160 / max($lebar, 1));
                $w = max(1, (int) round($lebar * $skala));
                $h = max(1, (int) round($tinggi * $skala));

                $dst = imagecreatetruecolor($w, $h);
                imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
                imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $lebar, $tinggi);

                ob_start();
                imagejpeg($dst, null, 80);
                $jpeg = ob_get_clean();

                return 'data:image/jpeg;base64,' . base64_encode($jpeg);
            }
        }

        // Tanpa GD: pakai file asli bila formatnya didukung DomPDF
        $ext = strtolower(pathinfo($nama, PATHINFO_EXTENSION));
        $mime = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png'][$ext] ?? null;

        return $mime ? 'data:' . $mime . ';base64,' . base64_encode($isi) : null;
    }

    private function rules(bool $gambarWajib): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'in:' . implode(',', self::KATEGORI)],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'porsi' => ['nullable', 'string', 'max:255'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:tersedia,habis'],
        ];
    }
}
