<?php

namespace App\Repositories\Contracts;

use App\Models\KelasKursus;
use Illuminate\Support\Collection;

interface KelasRepositoryInterface
{
    public function semua(): Collection;

    public function cariById(int $id): ?KelasKursus;

    public function simpan(array $data): KelasKursus;

    public function hitungPeserta(int $kelasId): int;
}
