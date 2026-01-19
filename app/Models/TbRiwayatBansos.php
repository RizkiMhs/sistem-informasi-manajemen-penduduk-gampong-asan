<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbRiwayatBansos extends Model
{
    protected $table = 'tb_riwayat_bansos';
    protected $primaryKey = 'id_bansos';

    protected $fillable = [
        'nik', 'jenis_bantuan', 'tahun_anggaran', 'status_aktif'
    ];

    public function penduduk()
    {
        return $this->belongsTo(TbPenduduk::class, 'nik', 'nik');
    }
}