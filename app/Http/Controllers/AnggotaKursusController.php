<?php

namespace App\Http\Controllers;

use App\Services\AnggotaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnggotaKursusController extends Controller
{
    public function __construct(private AnggotaService $service)
    {
    }

    public function index(): JsonResponse
    {
        return $this->sukses('Daftar anggota kursus', $this->service->semua());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_anggota' => 'required|string|max:30|unique:anggota_kursus,no_anggota',
            'umur' => 'required|integer|min:5|max:100',
            'alamat' => 'required|string',
        ]);

        return $this->sukses('Anggota berhasil ditambahkan', $this->service->tambah($data), 201);
    }

    public function show(int $id): JsonResponse
    {
        return $this->sukses('Detail anggota', $this->service->cari($id));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'nama' => 'sometimes|string|max:100',
            'no_anggota' => ['sometimes', 'string', 'max:30', Rule::unique('anggota_kursus', 'no_anggota')->ignore($id)],
            'umur' => 'sometimes|integer|min:5|max:100',
            'alamat' => 'sometimes|string',
        ]);

        return $this->sukses('Anggota berhasil diperbarui', $this->service->ubah($id, $data));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->hapus($id);

        return $this->sukses('Anggota berhasil dihapus');
    }
}
