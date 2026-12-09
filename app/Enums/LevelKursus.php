<?php

namespace App\Enums;

enum LevelKursus: string
{
    case N5 = 'N5';
    case N4 = 'N4';
    case N3 = 'N3';
    case N2 = 'N2';
    case N1 = 'N1';

    public function label(): string
    {
        return match ($this) {
            self::N5 => 'JLPT N5 (Pemula)',
            self::N4 => 'JLPT N4 (Dasar)',
            self::N3 => 'JLPT N3 (Menengah)',
            self::N2 => 'JLPT N2 (Menengah Atas)',
            self::N1 => 'JLPT N1 (Mahir)',
        };
    }

    /** Nilai akhir minimal agar peserta dinyatakan lulus pada level ini. */
    public function nilaiMinimalLulus(): int
    {
        return match ($this) {
            self::N5 => 60,
            self::N4 => 65,
            self::N3 => 70,
            self::N2 => 75,
            self::N1 => 80,
        };
    }

    public function levelBerikutnya(): ?self
    {
        return match ($this) {
            self::N5 => self::N4,
            self::N4 => self::N3,
            self::N3 => self::N2,
            self::N2 => self::N1,
            self::N1 => null,
        };
    }
}
