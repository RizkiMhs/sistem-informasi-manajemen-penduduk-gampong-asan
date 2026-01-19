<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbPenduduk extends Model
{
    protected $table = 'tb_penduduk';
    protected $primaryKey = 'nik';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'nik', 'no_kk', 'nama_lengkap', 'tgl_lahir', 
        'jenis_kelamin', 'nama_ibu_kandung', 'pekerjaan', 'status_mutasi', 'status_hubungan',
    ];

    // Relasi: Penduduk milik 1 KK
    public function kartuKeluarga()
    {
        return $this->belongsTo(TbKartuKeluarga::class, 'no_kk', 'no_kk');
    }

    // Relasi: 1 Penduduk punya banyak Riwayat Bansos
    public function bansos()
    {
        return $this->hasMany(TbRiwayatBansos::class, 'nik', 'nik');
    }

    // Relasi: Satu Penduduk bisa punya banyak riwayat bansos
    public function riwayatBansos()
    {
        return $this->hasMany(TbRiwayatBansos::class, 'nik', 'nik');
    }
}