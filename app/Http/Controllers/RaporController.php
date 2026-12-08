<?php

namespace App\Http\Controllers;

use App\Services\RaporService;
use Illuminate\Http\JsonResponse;

class RaporController extends Controller
{
    public function __construct(private RaporService $service)
    {
    }

    public function show(int $pendaftaranId): JsonResponse
    {
        return $this->sukses('Rapor peserta', $this->service->buat($pendaftaranId)->toArray());
    }
}
