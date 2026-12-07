<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Menu;
use App\Models\ProfilPerusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalMenu' => Menu::count(),
            'menuTersedia' => Menu::where('status', 'tersedia')->count(),
            'totalArtikel' => Artikel::count(),
            'totalGaleri' => Galeri::count(),
            'profil' => ProfilPerusahaan::first(),
            'menuTerbaru' => Menu::latest('id')->take(5)->get(),
            'artikelTerbaru' => Artikel::latest('id')->take(5)->get(),
        ]);
    }
}
