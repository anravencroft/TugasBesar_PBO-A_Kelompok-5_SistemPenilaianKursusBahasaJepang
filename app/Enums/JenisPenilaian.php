<?php

namespace App\Enums;

enum JenisPenilaian: string
{
    case KOSAKATA = 'kosakata';
    case TATA_BAHASA = 'tata_bahasa';
    case MEMBACA = 'membaca';
    case MENDENGAR = 'mendengar';
    case BERBICARA = 'berbicara';

    public function label(): string
    {
        return match ($this) {
            self::KOSAKATA => 'Kosakata (Moji-Goi)',
            self::TATA_BAHASA => 'Tata Bahasa (Bunpou)',
            self::MEMBACA => 'Membaca (Dokkai)',
            self::MENDENGAR => 'Mendengar (Choukai)',
            self::BERBICARA => 'Berbicara (Kaiwa)',
        };
    }

    /** Bobot tiap komponen terhadap nilai akhir. Total semua bobot = 1.0 */
    public function bobot(): float
    {
        return match ($this) {
            self::KOSAKATA => 0.20,
            self::TATA_BAHASA => 0.25,
            self::MEMBACA => 0.20,
            self::MENDENGAR => 0.20,
            self::BERBICARA => 0.15,
        };
    }
}
