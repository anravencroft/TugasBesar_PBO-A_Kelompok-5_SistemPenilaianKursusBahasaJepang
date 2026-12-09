<?php

namespace App\Contracts;

use App\DataTransferObjects\NilaiItem;

interface PenghitungNilaiInterface
{
    /** @param NilaiItem[] $nilai */
    public function hitung(array $nilai): float;

    public function nama(): string;
}
