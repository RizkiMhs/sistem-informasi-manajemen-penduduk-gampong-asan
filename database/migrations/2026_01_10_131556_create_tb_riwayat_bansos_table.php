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
        Schema::create('tb_riwayat_bansos', function (Blueprint $table) {
            $table->id('id_bansos');
            // Relasi ke tb_penduduk (NIK)
            $table->string('nik', 16);
            $table->foreign('nik')->references('nik')->on('tb_penduduk')->onDelete('cascade'); // [cite: 80]

            $table->string('jenis_bantuan', 50); // PKH, BPNT, BLT, dll [cite: 80]
            $table->year('tahun_anggaran'); // 2024, 2025 [cite: 80]
            $table->enum('status_aktif', ['aktif', 'nonaktif'])->default('aktif'); // [cite: 80]

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_riwayat_bansos');
    }
};
