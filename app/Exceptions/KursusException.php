<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

/** Induk semua custom exception (hierarki pewarisan). */
abstract class KursusException extends Exception
{
    abstract public function statusCode(): int;

    /** Data spesifik yang dibawa exception. */
    public function data(): array
    {
        return [];
    }

    public function render($request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $this->getMessage(),
            'errors' => $this->data(),
        ], $this->statusCode());
    }
}
