<?php

namespace App\Exceptions;

class KelasTidakDitemukanException extends KursusException
{
    public function __construct(public readonly int $kelasId)
    {
        parent::__construct("Kelas dengan ID {$kelasId} tidak ditemukan.");
    }

    public function statusCode(): int
    {
        return 404;
    }

    public function data(): array
    {
        return ['kelas_id' => $this->kelasId];
    }
}
