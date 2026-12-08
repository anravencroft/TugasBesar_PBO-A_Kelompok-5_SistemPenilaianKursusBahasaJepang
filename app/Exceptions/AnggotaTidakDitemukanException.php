<?php

namespace App\Exceptions;

class AnggotaTidakDitemukanException extends KursusException
{
    public function __construct(public readonly int $anggotaId)
    {
        parent::__construct("Anggota dengan ID {$anggotaId} tidak ditemukan.");
    }

    public function statusCode(): int
    {
        return 404;
    }

    public function data(): array
    {
        return ['anggota_id' => $this->anggotaId];
    }
}
