<?php

namespace App\Exceptions;

class PendaftaranTidakDitemukanException extends KursusException
{
    public function __construct(public readonly int $pendaftaranId)
    {
        parent::__construct("Pendaftaran dengan ID {$pendaftaranId} tidak ditemukan.");
    }

    public function statusCode(): int
    {
        return 404;
    }

    public function data(): array
    {
        return ['pendaftaran_id' => $this->pendaftaranId];
    }
}
