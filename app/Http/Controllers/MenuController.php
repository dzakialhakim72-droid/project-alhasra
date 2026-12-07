<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        // Semua menu, dikelompokkan per kategori (Bakso, Mie Ayam, Minuman)
        $menus = Menu::orderBy('id')->get()->groupBy('kategori');

        return view('page.menu', compact('menus'));
    }

    public function show($id)
    {
        $menu = Menu::findOrFail($id);

        // Menu lain di kategori yang sama
        $lainnya = Menu::where('kategori', $menu->kategori)
            ->where('id', '!=', $menu->id)
            ->orderBy('id')
            ->get();

        return view('page.menu-detail', compact('menu', 'lainnya'));
    }
}
