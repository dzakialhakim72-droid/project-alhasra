<?php

use App\Http\Controllers\Admin\ArtikelController as AdminArtikelController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GaleriController as AdminGaleriController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Models\Menu;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $menus = Menu::all();

    return view('page.home', [
        'total' => $menus->count(),
        'termurah' => $menus->min('harga') ?? 0,
    ]);
})->name('home');

Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{id}', [MenuController::class, 'show'])->name('menu.show');

Route::get('/about', function () {
    return view('page.about');
})->name('about');

/*
|--------------------------------------------------------------------------
| Halaman publik tambahan (Artikel & Galeri)
|--------------------------------------------------------------------------
*/
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');
Route::get('/artikel/{slug}', [ArtikelController::class, 'show'])->name('artikel.show');
Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');

/*
|--------------------------------------------------------------------------
| Authentication manual (Session + Hash)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Halaman Admin (dilindungi middleware 'admin')
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/menu/laporan', [AdminMenuController::class, 'laporan'])->name('menu.laporan');
    Route::resource('menu', AdminMenuController::class)->except('show');

    Route::resource('artikel', AdminArtikelController::class)->except('show');
    Route::resource('galeri', AdminGaleriController::class)->except('show');

    Route::get('/profil', [AdminProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
});
