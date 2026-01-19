<?php

namespace App\Http\Controllers;

use App\Models\TbProfilEkonomi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class GeuchikLaporanController extends Controller
{
    // 1. Tampilan Halaman Laporan
    public function index()
    {
        return view('geuchik.laporan.index');
    }

    // 2. Proses Cetak PDF Musdes
    public function cetakMusdes()
    {
        // Ambil data yang SUDAH DISETUJUI oleh Geuchik dan LAYAK
        $data = TbProfilEkonomi::with('kartuKeluarga')
                ->where('validasi_geuchik', 'disetujui')
                ->where('rekomendasi_sistem', 'layak')
                ->get();

        // Kita gunakan view PDF yang sama dengan Admin agar konsisten
        $pdf = Pdf::loadView('admin.laporan.pdf_musdes', compact('data'));
        
        return $pdf->stream('Laporan-Musdes-Final-'.date('Y').'.pdf');
    }
}