<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';

    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'harga',
        'porsi',
        'gambar',
        'status',
    ];

    // Contoh pemakaian di view: {{ $menu->harga_rupiah }} => Rp 17.000
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
