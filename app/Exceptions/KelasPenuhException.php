<?php

namespace App\Exceptions;

class KelasPenuhException extends KursusException
{
    public function __construct(
        public readonly int $kelasId,
        public readonly int $kapasitas,
    ) {
        parent::__construct("Kelas {$kelasId} sudah penuh (kapasitas {$kapasitas} peserta).");
    }

    public function statusCode(): int
    {
        return 422;
    }

    public function data(): array
    {
        return ['kelas_id' => $this->kelasId, 'kapasitas' => $this->kapasitas];
    }
}
