<?php

namespace App\ValueObjects;

use App\Enums\JenisPenilaian;

final class DetailNilai
{
    public function __construct(
        private JenisPenilaian $jenis,
        private float $skor,
    ) {
    }

    public function kontribusi(): float
    {
        return round($this->skor * $this->jenis->bobot(), 2);
    }

    public function toArray(): array
    {
        return [
            'jenis' => $this->jenis->value,
            'label' => $this->jenis->label(),
            'skor' => $this->skor,
            'bobot' => $this->jenis->bobot(),
            'kontribusi' => $this->kontribusi(),
        ];
    }
}
