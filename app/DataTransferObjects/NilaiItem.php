<?php

namespace App\DataTransferObjects;

use App\Enums\JenisPenilaian;

final readonly class NilaiItem
{
    public function __construct(
        public JenisPenilaian $jenis,
        public float $skor,
    ) {
    }
}
