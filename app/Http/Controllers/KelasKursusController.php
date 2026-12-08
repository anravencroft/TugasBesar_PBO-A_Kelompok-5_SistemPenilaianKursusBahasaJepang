<?php

namespace App\Http\Controllers;

use App\Enums\LevelKursus;
use App\Services\KelasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KelasKursusController extends Controller
{
    public function __construct(private KelasService $service)
    {
    }

    public function index(): JsonResponse
    {
        return $this->sukses('Daftar kelas kursus', $this->service->semua());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama_kelas' => 'required|string|max:100',
            'level' => ['required', Rule::enum(LevelKursus::class)],
            'kapasitas' => 'required|integer|min:1',
            'pengajar_id' => 'required|integer|exists:pengajar,id',
        ]);

        return $this->sukses('Kelas berhasil ditambahkan', $this->service->tambah($data), 201);
    }

    public function show(int $id): JsonResponse
    {
        return $this->sukses('Detail kelas', $this->service->cari($id));
    }
}
