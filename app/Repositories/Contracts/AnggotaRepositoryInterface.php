<?php

namespace App\Repositories\Contracts;

use App\Models\AnggotaKursus;
use Illuminate\Support\Collection;

interface AnggotaRepositoryInterface
{
    public function semua(): Collection;

    public function cariById(int $id): ?AnggotaKursus;

    public function simpan(array $data): AnggotaKursus;

    public function ubah(AnggotaKursus $anggota, array $data): AnggotaKursus;

    public function hapus(AnggotaKursus $anggota): void;
}
