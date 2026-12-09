<?php

namespace App\Services;

use App\Exceptions\AnggotaTidakDitemukanException;
use App\Exceptions\KelasPenuhException;
use App\Exceptions\KelasTidakDitemukanException;
use App\Exceptions\PendaftaranGandaException;
use App\Models\Pendaftaran;
use App\Repositories\Contracts\AnggotaRepositoryInterface;
use App\Repositories\Contracts\KelasRepositoryInterface;
use App\Repositories\Contracts\PendaftaranRepositoryInterface;

class PendaftaranService
{
    public function __construct(
        private AnggotaRepositoryInterface $anggotaRepo,
        private KelasRepositoryInterface $kelasRepo,
        private PendaftaranRepositoryInterface $pendaftaranRepo,
    ) {
    }

    public function daftarkan(int $anggotaId, int $kelasId): Pendaftaran
    {
        if ($this->anggotaRepo->cariById($anggotaId) === null) {
            throw new AnggotaTidakDitemukanException($anggotaId);
        }

        $kelas = $this->kelasRepo->cariById($kelasId);
        if ($kelas === null) {
            throw new KelasTidakDitemukanException($kelasId);
        }

        if ($this->pendaftaranRepo->sudahTerdaftar($anggotaId, $kelasId)) {
            throw new PendaftaranGandaException($anggotaId, $kelasId);
        }

        if ($this->kelasRepo->hitungPeserta($kelasId) >= $kelas->kapasitas) {
            throw new KelasPenuhException($kelasId, $kelas->kapasitas);
        }

        return $this->pendaftaranRepo->simpan($anggotaId, $kelasId);
    }
}
