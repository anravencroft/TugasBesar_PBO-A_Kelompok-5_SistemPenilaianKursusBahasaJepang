<?php

namespace App\Repositories\Eloquent;

use App\Models\KelasKursus;
use App\Models\Pendaftaran;
use App\Repositories\Contracts\KelasRepositoryInterface;
use Illuminate\Support\Collection;

class KelasRepository implements KelasRepositoryInterface
{
    public function semua(): Collection
    {
        return KelasKursus::with('pengajar')->get();
    }

    public function cariById(int $id): ?KelasKursus
    {
        return KelasKursus::with('pengajar')->find($id);
    }

    public function simpan(array $data): KelasKursus
    {
        return KelasKursus::create($data)->load('pengajar');
    }

    public function hitungPeserta(int $kelasId): int
    {
        return Pendaftaran::where('kelas_kursus_id', $kelasId)->count();
    }
}
