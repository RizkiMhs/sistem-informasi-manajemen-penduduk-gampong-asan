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
        Schema::create('tb_kartu_keluarga', function (Blueprint $table) {
            // No KK 16 Digit sebagai Primary Key
            $table->string('no_kk', 16)->primary(); // [cite: 71]
            $table->string('nama_kepala_keluarga', 100); // [cite: 71]
            $table->string('alamat_dusun', 50); // [cite: 71]
            $table->string('rt_rw', 10); // [cite: 71]
            $table->date('tgl_input')->useCurrent(); // [cite: 71]
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_kartu_keluarga');
    }
};
