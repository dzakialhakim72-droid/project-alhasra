<?php

namespace App\Http\Controllers;

use App\Models\Galeri;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::latest('id')->get();

        return view('page.galeri', compact('galeris'));
    }
}
