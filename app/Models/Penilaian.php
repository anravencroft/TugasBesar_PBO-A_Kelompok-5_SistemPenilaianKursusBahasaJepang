<?php

namespace App\Models;

use App\Enums\JenisPenilaian;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = ['pendaftaran_id', 'jenis', 'skor', 'catatan'];

    protected $casts = [
        'jenis' => JenisPenilaian::class,
        'skor' => 'float',
    ];

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
