<?php

namespace App\Http\Controllers;

use App\Models\TbKartuKeluarga;
use App\Models\TbProfilEkonomi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Panggil library PDF

class LaporanController extends Controller
{
    // 1. Tampilan Halaman Laporan (Pilih Menu Cetak)
    public function index()
    {
        return view('admin.laporan.index');
    }

    // 2. Cetak Profil KK (Per Keluarga)
    public function cetakKK($no_kk)
    {
        $kk = TbKartuKeluarga::with(['anggota', 'profilEkonomi'])->findOrFail($no_kk);
        
        // Load view khusus PDF
        $pdf = Pdf::loadView('admin.laporan.pdf_kk', compact('kk'));
        
        // Download atau Stream (Tampil di browser)
        return $pdf->stream('Laporan-KK-'.$no_kk.'.pdf');
    }

    // 3. Cetak Laporan Musdes (Daftar Warga Miskin)
    public function cetakMusdes()
    {
        // Ambil data yang sudah disetujui Geuchik dan statusnya Layak
        $data = TbProfilEkonomi::with('kartuKeluarga')
                ->where('validasi_geuchik', 'disetujui')
                ->where('rekomendasi_sistem', 'layak')
                ->get();

        $pdf = Pdf::loadView('admin.laporan.pdf_musdes', compact('data'));
        return $pdf->stream('Laporan-Musdes-'.date('Y').'.pdf');
    }
}