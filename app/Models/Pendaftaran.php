<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $fillable = ['anggota_kursus_id', 'kelas_kursus_id', 'tanggal_daftar'];

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(AnggotaKursus::class, 'anggota_kursus_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(KelasKursus::class, 'kelas_kursus_id');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'pendaftaran_id');
    }
}
