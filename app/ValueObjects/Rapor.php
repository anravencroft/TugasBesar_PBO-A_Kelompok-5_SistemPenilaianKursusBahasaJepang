<?php

namespace App\ValueObjects;

use App\DataTransferObjects\NilaiItem;
use App\Enums\LevelKursus;
use App\Enums\PredikatNilai;

/**
 * Rapor memiliki (composition) kumpulan DetailNilai.
 * DetailNilai dibuat dan dimiliki oleh Rapor, tidak hidup di luar Rapor.
 */
final class Rapor
{
    /** @var DetailNilai[] */
    private array $detail = [];

    /** @param NilaiItem[] $nilai */
    public function __construct(
        private string $namaAnggota,
        private string $namaKelas,
        private LevelKursus $level,
        array $nilai,
        private float $nilaiAkhir,
    ) {
        foreach ($nilai as $item) {
            $this->detail[] = new DetailNilai($item->jenis, $item->skor);
        }
    }

    /** @return DetailNilai[] */
    public function detail(): array
    {
        return $this->detail;
    }

    public function lulus(): bool
    {
        return $this->nilaiAkhir >= $this->level->nilaiMinimalLulus();
    }

    public function predikat(): PredikatNilai
    {
        return PredikatNilai::dariSkor($this->nilaiAkhir);
    }

    public function toArray(): array
    {
        return [
            'nama_anggota' => $this->namaAnggota,
            'kelas' => $this->namaKelas,
            'level' => $this->level->label(),
            'detail' => array_map(fn (DetailNilai $d) => $d->toArray(), $this->detail),
            'nilai_akhir' => $this->nilaiAkhir,
            'predikat' => $this->predikat()->value,
            'keterangan_predikat' => $this->predikat()->keterangan(),
            'nilai_minimal_lulus' => $this->level->nilaiMinimalLulus(),
            'status' => $this->lulus() ? 'LULUS' : 'TIDAK LULUS',
        ];
    }
}
