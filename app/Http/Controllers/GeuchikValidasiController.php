<?php

namespace App\Http\Controllers;

use App\Models\TbProfilEkonomi;
use Illuminate\Http\Request;

class GeuchikValidasiController extends Controller
{
    // 1. Tampilkan Daftar Usulan (Hanya yang Pending)
    public function index()
    {
        // Ambil data profil yang status validasinya masih 'pending'
        // Sertakan data KK agar kita tahu nama kepala keluarganya
        $usulan = TbProfilEkonomi::with('kartuKeluarga')
                    ->where('validasi_geuchik', 'pending')
                    ->orderByDesc('skor_kemiskinan') // Urutkan dari yang termiskin (skor tinggi)
                    ->paginate(10);

        return view('geuchik.validasi.index', compact('usulan'));
    }

    // 2. Proses Setujui (Approve)
    public function approve($id)
    {
        $profil = TbProfilEkonomi::findOrFail($id);
        
        $profil->update([
            'validasi_geuchik' => 'disetujui'
        ]);

        return redirect()->back()->with('success', 'Usulan berhasil DISETUJUI dan masuk Data Terpadu.');
    }

    // 3. Proses Tolak (Reject)
    public function reject($id)
    {
        $profil = TbProfilEkonomi::findOrFail($id);
        
        $profil->update([
            'validasi_geuchik' => 'ditolak'
        ]);

        return redirect()->back()->with('error', 'Usulan telah DITOLAK.');
    }
}