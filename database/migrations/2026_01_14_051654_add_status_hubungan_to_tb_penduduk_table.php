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
        Schema::table('tb_penduduk', function (Blueprint $table) {
            // Tambahkan kolom baru 'status_hubungan' setelah kolom 'pekerjaan'
            $table->string('status_hubungan', 50)->nullable()->after('pekerjaan');
        });
    }

    public function down()
    {
        Schema::table('tb_penduduk', function (Blueprint $table) {
            $table->dropColumn('status_hubungan');
        });
    }
};
