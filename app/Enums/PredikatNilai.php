<?php

namespace App\Enums;

enum PredikatNilai: string
{
    case A = 'A';
    case B = 'B';
    case C = 'C';
    case D = 'D';
    case E = 'E';

    public static function dariSkor(float $skor): self
    {
        return match (true) {
            $skor >= 85 => self::A,
            $skor >= 75 => self::B,
            $skor >= 65 => self::C,
            $skor >= 50 => self::D,
            default => self::E,
        };
    }

    public function keterangan(): string
    {
        return match ($this) {
            self::A => 'Sangat Baik',
            self::B => 'Baik',
            self::C => 'Cukup',
            self::D => 'Kurang',
            self::E => 'Sangat Kurang',
        };
    }
}
