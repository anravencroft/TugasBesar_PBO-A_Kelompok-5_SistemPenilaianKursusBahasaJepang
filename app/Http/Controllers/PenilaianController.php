<?php

namespace App\Http\Controllers;

use App\Enums\JenisPenilaian;
use App\Services\PenilaianService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenilaianController extends Controller
{
    public function __construct(private PenilaianService $service)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'pendaftaran_id' => 'required|integer',
            'jenis' => ['required', Rule::enum(JenisPenilaian::class)],
            'skor' => 'required|numeric',
            'catatan' => 'nullable|string',
        ]);

        $nilai = $this->service->inputNilai(
            $data['pendaftaran_id'],
            JenisPenilaian::from($data['jenis']),
            (float) $data['skor'],
            $data['catatan'] ?? null,
        );

        return $this->sukses('Nilai berhasil disimpan', $nilai, 201);
    }
}
