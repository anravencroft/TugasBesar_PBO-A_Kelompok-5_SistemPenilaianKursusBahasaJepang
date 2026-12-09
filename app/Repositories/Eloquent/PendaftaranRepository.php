<?php

namespace App\Repositories\Eloquent;

use App\DataTransferObjects\InfoPendaftaran;
use App\Models\Pendaftaran;
use App\Repositories\Contracts\PendaftaranRepositoryInterface;

class PendaftaranRepository implements PendaftaranRepositoryInterface
{
    public function cariById(int $id): ?Pendaftaran
    {
        return Pendaftaran::find($id);
    }

    public function ambilInfo(int $id): ?InfoPendaftaran
    {
        $p = Pendaftaran::with(['anggota', 'kelas'])->find($id);

        if ($p === null) {
            return null;
        }

        return new InfoPendaftaran($p->anggota->nama, $p->kelas->nama_kelas, $p->kelas->level);
    }

    public function sudahTerdaftar(int $anggotaId, int $kelasId): bool
    {
        return Pendaftaran::where('anggota_kursus_id', $anggotaId)
            ->where('kelas_kursus_id', $kelasId)
            ->exists();
    }

    public function simpan(int $anggotaId, int $kelasId): Pendaftaran
    {
        return Pendaftaran::create([
            'anggota_kursus_id' => $anggotaId,
            'kelas_kursus_id' => $kelasId,
            'tanggal_daftar' => now()->toDateString(),
        ]);
    }
}
