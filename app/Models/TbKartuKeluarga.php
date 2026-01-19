<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbKartuKeluarga extends Model
{
    protected $table = 'tb_kartu_keluarga';
    protected $primaryKey = 'no_kk'; // Primary key string
    public $incrementing = false; // Mematikan auto-increment
    protected $keyType = 'string'; // Tipe data string

    protected $fillable = [
        'no_kk', 'nama_kepala_keluarga', 'alamat_dusun', 'rt_rw', 'tgl_input'
    ];

    // Relasi: 1 KK punya banyak Anggota Keluarga (Penduduk)
    public function anggota()
    {
        return $this->hasMany(TbPenduduk::class, 'no_kk', 'no_kk');
    }

    // Relasi: 1 KK punya 1 Profil Ekonomi
    public function profilEkonomi()
    {
        return $this->hasOne(TbProfilEkonomi::class, 'no_kk', 'no_kk');
    }
}