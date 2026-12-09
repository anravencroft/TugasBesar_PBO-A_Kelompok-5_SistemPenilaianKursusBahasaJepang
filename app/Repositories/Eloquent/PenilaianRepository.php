<?php

namespace App\Repositories\Eloquent;

use App\DataTransferObjects\NilaiItem;
use App\Enums\JenisPenilaian;
use App\Models\Penilaian;
use App\Repositories\Contracts\PenilaianRepositoryInterface;

class PenilaianRepository implements PenilaianRepositoryInterface
{
    public function simpanAtauPerbarui(int $pendaftaranId, JenisPenilaian $jenis, float $skor, ?string $catatan): Penilaian
    {
        return Penilaian::updateOrCreate(
            ['pendaftaran_id' => $pendaftaranId, 'jenis' => $jenis->value],
            ['skor' => $skor, 'catatan' => $catatan],
        );
    }

    public function ambilNilaiByPendaftaran(int $pendaftaranId): array
    {
        return Penilaian::where('pendaftaran_id', $pendaftaranId)
            ->get()
            ->map(fn (Penilaian $p) => new NilaiItem($p->jenis, (float) $p->skor))
            ->all();
    }
}
