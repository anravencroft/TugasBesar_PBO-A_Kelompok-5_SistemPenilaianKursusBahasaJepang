<?php

use App\Http\Controllers\AnggotaKursusController;
use App\Http\Controllers\KelasKursusController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\RaporController;
use Illuminate\Support\Facades\Route;

// Prefix otomatis /api
Route::get('/anggota', [AnggotaKursusController::class, 'index']);
Route::post('/anggota', [AnggotaKursusController::class, 'store']);
Route::get('/anggota/{id}', [AnggotaKursusController::class, 'show']);
Route::put('/anggota/{id}', [AnggotaKursusController::class, 'update']);
Route::delete('/anggota/{id}', [AnggotaKursusController::class, 'destroy']);

Route::get('/kelas', [KelasKursusController::class, 'index']);
Route::post('/kelas', [KelasKursusController::class, 'store']);
Route::get('/kelas/{id}', [KelasKursusController::class, 'show']);

Route::post('/pendaftaran', [PendaftaranController::class, 'store']);
Route::post('/penilaian', [PenilaianController::class, 'store']);
Route::get('/rapor/{pendaftaranId}', [RaporController::class, 'show']);
