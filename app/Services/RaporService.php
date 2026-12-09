<?php

namespace App\Services;

use App\Contracts\PenghitungNilaiInterface;
use App\Exceptions\PendaftaranTidakDitemukanException;
use App\Repositories\Contracts\PendaftaranRepositoryInterface;
use App\Repositories\Contracts\PenilaianRepositoryInterface;
use App\ValueObjects\Rapor;

class RaporService
{
    public function __construct(
        private PendaftaranRepositoryInterface $pendaftaranRepo,
        private PenilaianRepositoryInterface $penilaianRepo,
        private PenghitungNilaiInterface $penghitung,
    ) {
    }

    public function buat(int $pendaftaranId): Rapor
    {
        $info = $this->pendaftaranRepo->ambilInfo($pendaftaranId)
            ?? throw new PendaftaranTidakDitemukanException($pendaftaranId);

        $nilai = $this->penilaianRepo->ambilNilaiByPendaftaran($pendaftaranId);
        $nilaiAkhir = $this->penghitung->hitung($nilai);

        return new Rapor($info->namaAnggota, $info->namaKelas, $info->level, $nilai, $nilaiAkhir);
    }
}
