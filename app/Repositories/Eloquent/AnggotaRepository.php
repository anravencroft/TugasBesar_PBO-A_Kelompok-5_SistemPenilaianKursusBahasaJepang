<?php

namespace App\Repositories\Eloquent;

use App\Models\AnggotaKursus;
use App\Repositories\Contracts\AnggotaRepositoryInterface;
use Illuminate\Support\Collection;

class AnggotaRepository implements AnggotaRepositoryInterface
{
    public function semua(): Collection
    {
        return AnggotaKursus::orderBy('nama')->get();
    }

    public function cariById(int $id): ?AnggotaKursus
    {
        return AnggotaKursus::find($id);
    }

    public function simpan(array $data): AnggotaKursus
    {
        return AnggotaKursus::create($data);
    }

    public function ubah(AnggotaKursus $anggota, array $data): AnggotaKursus
    {
        $anggota->update($data);

        return $anggota->refresh();
    }

    public function hapus(AnggotaKursus $anggota): void
    {
        $anggota->delete();
    }
}
