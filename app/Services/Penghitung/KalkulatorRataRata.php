<?php

namespace App\Services\Penghitung;

class KalkulatorRataRata extends AbstractPenghitungNilai
{
    public function nama(): string
    {
        return 'Rata-rata biasa';
    }

    protected function proses(array $nilai): float
    {
        if (count($nilai) === 0) {
            return 0.0;
        }

        $jumlah = array_sum(array_map(fn ($item) => $item->skor, $nilai));

        return round($jumlah / count($nilai), 2);
    }
}
