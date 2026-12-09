<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_kursus_id')->constrained('anggota_kursus')->cascadeOnDelete();
            $table->foreignId('kelas_kursus_id')->constrained('kelas_kursus')->cascadeOnDelete();
            $table->date('tanggal_daftar');
            $table->timestamps();
            $table->unique(['anggota_kursus_id', 'kelas_kursus_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
