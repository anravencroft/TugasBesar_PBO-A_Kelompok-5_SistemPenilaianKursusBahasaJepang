<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pengajar extends Model
{
    protected $table = 'pengajar';

    protected $fillable = ['nama', 'email', 'spesialisasi'];

    public function kelas(): HasMany
    {
        return $this->hasMany(KelasKursus::class, 'pengajar_id');
    }
}
