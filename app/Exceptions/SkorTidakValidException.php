<?php

namespace App\Exceptions;

use App\Enums\JenisPenilaian;

class SkorTidakValidException extends KursusException
{
    public function __construct(
        public readonly float $skor,
        public readonly JenisPenilaian $jenis,
    ) {
        parent::__construct("Skor {$skor} untuk {$jenis->label()} tidak valid. Skor harus 0 sampai 100.");
    }

    public function statusCode(): int
    {
        return 422;
    }

    public function data(): array
    {
        return ['skor' => $this->skor, 'jenis' => $this->jenis->value];
    }
}
