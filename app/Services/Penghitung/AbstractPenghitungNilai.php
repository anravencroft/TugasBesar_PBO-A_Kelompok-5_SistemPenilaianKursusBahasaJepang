<?php

namespace App\Services\Penghitung;

use App\Contracts\PenghitungNilaiInterface;
use App\DataTransferObjects\NilaiItem;
use App\Exceptions\SkorTidakValidException;

abstract class AbstractPenghitungNilai implements PenghitungNilaiInterface
{
    /** @param NilaiItem[] $nilai */
    public function hitung(array $nilai): float
    {
        foreach ($nilai as $item) {
            if ($item->skor < 0 || $item->skor > 100) {
                throw new SkorTidakValidException($item->skor, $item->jenis);
            }
        }

        return $this->proses($nilai);
    }

    /** @param NilaiItem[] $nilai */
    abstract protected function proses(array $nilai): float;
}
