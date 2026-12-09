<?php

namespace App\DataTransferObjects;

use App\Enums\LevelKursus;

final readonly class InfoPendaftaran
{
    public function __construct(
        public string $namaAnggota,
        public string $namaKelas,
        public LevelKursus $level,
    ) {
    }
}
