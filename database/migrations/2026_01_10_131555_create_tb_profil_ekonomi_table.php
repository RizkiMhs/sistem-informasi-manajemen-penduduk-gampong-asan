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
        Schema::create('tb_profil_ekonomi', function (Blueprint $table) {
            $table->id('id_profil');
            // Relasi: 1 KK punya 1 Profil
            $table->string('no_kk', 16);
            $table->foreign('no_kk')->references('no_kk')->on('tb_kartu_keluarga')->onDelete('cascade'); // [cite: 77]

            // Kriteria Scoring
            $table->enum('jenis_lantai', ['tanah', 'semen', 'keramik']); // [cite: 77]
            $table->enum('jenis_dinding', ['bambu', 'kayu', 'tembok']); // [cite: 77]
            $table->string('sumber_air', 50);
            $table->enum('aset_kendaraan', ['tidak_ada', 'motor', 'mobil']); // [cite: 77]

            // Foto Rumah (Path file)
            $table->string('foto_rumah_depan')->nullable();
            $table->string('foto_rumah_dalam')->nullable();

            // Hasil Hitung Sistem & Validasi
            $table->integer('skor_kemiskinan')->default(0); // [cite: 77]
            $table->enum('rekomendasi_sistem', ['layak', 'tidak_layak'])->nullable(); // Output Sistem [cite: 77]
            $table->enum('validasi_geuchik', ['pending', 'disetujui', 'ditolak'])->default('pending'); // Acc Geuchik [cite: 77]

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_profil_ekonomi');
    }
};
