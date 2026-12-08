<?php

namespace App\Exceptions;

class PendaftaranGandaException extends KursusException
{
    public function __construct(
        public readonly int $anggotaId,
        public readonly int $kelasId,
    ) {
        parent::__construct("Anggota {$anggotaId} sudah terdaftar di kelas {$kelasId}.");
    }

    public function statusCode(): int
    {
        return 409;
    }

    public function data(): array
    {
        return ['anggota_id' => $this->anggotaId, 'kelas_id' => $this->kelasId];
    }
}
