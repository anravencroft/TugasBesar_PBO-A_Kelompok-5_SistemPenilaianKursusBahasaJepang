<?php

namespace App\Services\Penghitung;

class KalkulatorBerbobot extends AbstractPenghitungNilai
{
    public function nama(): string
    {
        return 'Rata-rata berbobot';
    }

    protected function proses(array $nilai): float
    {
        $total = 0.0;
        $totalBobot = 0.0;

        foreach ($nilai as $item) {
            $total += $item->skor * $item->jenis->bobot();
            $totalBobot += $item->jenis->bobot();
        }

        return $totalBobot > 0 ? round($total / $totalBobot, 2) : 0.0;
    }
}
