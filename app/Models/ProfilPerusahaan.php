<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaans';

    protected $fillable = [
        'nama',
        'pengelola',
        'alamat',
        'jam_operasional',
        'layanan',
        'keunggulan',
        'instagram',
    ];
}
