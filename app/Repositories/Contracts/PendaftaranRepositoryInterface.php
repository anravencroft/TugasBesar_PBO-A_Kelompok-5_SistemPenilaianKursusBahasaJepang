<?php

namespace App\Repositories\Contracts;

use App\DataTransferObjects\InfoPendaftaran;
use App\Models\Pendaftaran;

interface PendaftaranRepositoryInterface
{
    public function cariById(int $id): ?Pendaftaran;

    public function ambilInfo(int $id): ?InfoPendaftaran;

    public function sudahTerdaftar(int $anggotaId, int $kelasId): bool;

    public function simpan(int $anggotaId, int $kelasId): Pendaftaran;
}
