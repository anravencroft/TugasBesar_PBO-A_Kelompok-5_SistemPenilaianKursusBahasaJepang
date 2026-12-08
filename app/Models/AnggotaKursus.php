<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaKursus extends Model
{
    protected $table = 'anggota_kursus';

    protected $fillable = [
        'nama',
        'no_anggota',
        'umur',
        'alamat',
    ];

    protected $casts = [
        'umur' => 'integer',
    ];
}
