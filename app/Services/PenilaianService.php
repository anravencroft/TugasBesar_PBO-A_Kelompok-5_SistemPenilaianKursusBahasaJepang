<?php

namespace App\Services;

use App\Enums\JenisPenilaian;
use App\Exceptions\PendaftaranTidakDitemukanException;
use App\Exceptions\SkorTidakValidException;
use App\Models\Penilaian;
use App\Repositories\Contracts\PendaftaranRepositoryInterface;
use App\Repositories\Contracts\PenilaianRepositoryInterface;

class PenilaianService
{
    public function __construct(
        private PendaftaranRepositoryInterface $pendaftaranRepo,
        private PenilaianRepositoryInterface $penilaianRepo,
    ) {
    }

    public function inputNilai(int $pendaftaranId, JenisPenilaian $jenis, float $skor, ?string $catatan = null): Penilaian
    {
        if ($skor < 0 || $skor > 100) {
            throw new SkorTidakValidException($skor, $jenis);
        }

        if ($this->pendaftaranRepo->cariById($pendaftaranId) === null) {
            throw new PendaftaranTidakDitemukanException($pendaftaranId);
        }

        return $this->penilaianRepo->simpanAtauPerbarui($pendaftaranId, $jenis, $skor, $catatan);
    }
}
