<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota_kursus', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->string('no_anggota', 30)->unique();
            $table->unsignedTinyInteger('umur');
            $table->text('alamat');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota_kursus');
    }
};
