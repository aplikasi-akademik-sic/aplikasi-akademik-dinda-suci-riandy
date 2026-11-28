<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur C: membuat tabel "jadwal" (jadwal perkuliahan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('kode_mk', 20);            // kode mata kuliah, misalnya IF101
            $table->string('mata_kuliah', 100);
            $table->unsignedTinyInteger('sks');       // angka 1 sampai 6
            $table->string('dosen', 100);             // nama dosen pengampu
            $table->string('hari', 10);               // Senin sampai Sabtu
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruang', 50);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
