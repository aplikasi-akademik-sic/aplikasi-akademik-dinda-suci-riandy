<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur B: membuat tabel "mahasiswa".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();      // NIM tidak boleh sama
            $table->string('nama', 100);
            $table->string('email', 100)->unique();   // email tidak boleh sama
            $table->string('jurusan', 100);
            $table->unsignedTinyInteger('semester');  // angka 1 sampai 14
            $table->timestamps();                     // kolom created_at dan updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
