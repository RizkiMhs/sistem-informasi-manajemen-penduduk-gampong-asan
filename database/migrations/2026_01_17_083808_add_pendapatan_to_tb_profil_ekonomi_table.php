<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('tb_profil_ekonomi', function (Blueprint $table) {
            // Menambahkan kolom decimal (angka uang) 
            // 15 digit total, 2 digit di belakang koma (opsional), nullable (boleh kosong)
            $table->decimal('jumlah_pendapatan_bulanan', 15, 2)->nullable()->after('no_kk');
        });
    }

    public function down()
    {
        Schema::table('tb_profil_ekonomi', function (Blueprint $table) {
            $table->dropColumn('jumlah_pendapatan_bulanan');
        });
    }
};
