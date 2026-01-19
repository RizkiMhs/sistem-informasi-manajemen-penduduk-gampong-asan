<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tb_penduduk', function (Blueprint $table) {
            $table->string('nik', 16)->primary(); // NIK 16 digit Unik [cite: 74]
            // Relasi ke tb_kartu_keluarga
            $table->string('no_kk', 16);
            $table->foreign('no_kk')->references('no_kk')->on('tb_kartu_keluarga')->onDelete('cascade'); // [cite: 74]

            $table->string('nama_lengkap', 100);
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('nama_ibu_kandung', 100); // Penting untuk verifikasi bansos [cite: 74]
            $table->string('pekerjaan', 50);
            // Status mutasi: hidup, mati, pindah
            $table->enum('status_mutasi', ['hidup', 'mati', 'pindah'])->default('hidup'); // [cite: 74]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_penduduk');
    }
};
