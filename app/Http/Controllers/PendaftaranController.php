<?php

namespace App\Http\Controllers;

use App\Services\PendaftaranService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function __construct(private PendaftaranService $service)
    {
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'anggota_kursus_id' => 'required|integer',
            'kelas_kursus_id' => 'required|integer',
        ]);

        $pendaftaran = $this->service->daftarkan($data['anggota_kursus_id'], $data['kelas_kursus_id']);

        return $this->sukses('Pendaftaran berhasil', $pendaftaran, 201);
    }
}
