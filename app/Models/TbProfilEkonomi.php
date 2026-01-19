<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TbProfilEkonomi extends Model
{
    protected $table = 'tb_profil_ekonomi';
    protected $primaryKey = 'id_profil';

    protected $fillable = [
        'no_kk', 'jenis_lantai', 'jenis_dinding', 'sumber_air', 'aset_kendaraan',
        'foto_rumah_depan', 'foto_rumah_dalam', 
        'skor_kemiskinan', 'rekomendasi_sistem', 'validasi_geuchik', 'jumlah_pendapatan_bulanan',
    ];

    public function kartuKeluarga()
    {
        return $this->belongsTo(TbKartuKeluarga::class, 'no_kk', 'no_kk');
    }
}