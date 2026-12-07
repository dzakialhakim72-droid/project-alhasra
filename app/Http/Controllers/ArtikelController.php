<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::where('status', 'terbit')->latest('id')->get();

        return view('page.artikel', compact('artikels'));
    }

    public function show($slug)
    {
        $artikel = Artikel::where('slug', $slug)->where('status', 'terbit')->firstOrFail();

        return view('page.artikel-detail', compact('artikel'));
    }
}
