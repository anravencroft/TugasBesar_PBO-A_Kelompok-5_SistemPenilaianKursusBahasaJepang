<?php

namespace App\Services;

use App\Exceptions\AnggotaTidakDitemukanException;
use App\Models\AnggotaKursus;
use App\Repositories\Contracts\AnggotaRepositoryInterface;
use Illuminate\Support\Collection;

class AnggotaService
{
    public function __construct(private AnggotaRepositoryInterface $anggotaRepo)
    {
    }

    public function semua(): Collection
    {
        return $this->anggotaRepo->semua();
    }

    public function cari(int $id): AnggotaKursus
    {
        return $this->anggotaRepo->cariById($id) ?? throw new AnggotaTidakDitemukanException($id);
    }

    public function tambah(array $data): AnggotaKursus
    {
        return $this->anggotaRepo->simpan($data);
    }

    public function ubah(int $id, array $data): AnggotaKursus
    {
        return $this->anggotaRepo->ubah($this->cari($id), $data);
    }

    public function hapus(int $id): void
    {
        $this->anggotaRepo->hapus($this->cari($id));
    }
}
