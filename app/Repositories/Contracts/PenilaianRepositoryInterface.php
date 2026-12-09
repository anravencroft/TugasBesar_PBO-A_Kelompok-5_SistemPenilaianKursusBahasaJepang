<?php

namespace App\Repositories\Contracts;

use App\DataTransferObjects\NilaiItem;
use App\Enums\JenisPenilaian;
use App\Models\Penilaian;

interface PenilaianRepositoryInterface
{
    public function simpanAtauPerbarui(int $pendaftaranId, JenisPenilaian $jenis, float $skor, ?string $catatan): Penilaian;

    /** @return NilaiItem[] */
    public function ambilNilaiByPendaftaran(int $pendaftaranId): array;
}
