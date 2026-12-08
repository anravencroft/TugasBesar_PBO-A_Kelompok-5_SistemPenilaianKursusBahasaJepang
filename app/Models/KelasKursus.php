<?php

namespace App\Models;

use App\Enums\LevelKursus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class KelasKursus extends Model
{
    protected $table = 'kelas_kursus';

    protected $fillable = ['nama_kelas', 'level', 'kapasitas', 'pengajar_id'];

    protected $casts = [
        'level' => LevelKursus::class,
        'kapasitas' => 'integer',
    ];

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(Pengajar::class, 'pengajar_id');
    }
}
