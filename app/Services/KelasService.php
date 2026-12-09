<?php

namespace App\Services;

use App\Exceptions\KelasTidakDitemukanException;
use App\Models\KelasKursus;
use App\Repositories\Contracts\KelasRepositoryInterface;
use Illuminate\Support\Collection;

class KelasService
{
    public function __construct(private KelasRepositoryInterface $kelasRepo)
    {
    }

    public function semua(): Collection
    {
        return $this->kelasRepo->semua();
    }

    public function cari(int $id): KelasKursus
    {
        return $this->kelasRepo->cariById($id) ?? throw new KelasTidakDitemukanException($id);
    }

    public function tambah(array $data): KelasKursus
    {
        return $this->kelasRepo->simpan($data);
    }
}
