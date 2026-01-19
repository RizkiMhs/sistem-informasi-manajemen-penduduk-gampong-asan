<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TbProfilEkonomi;
use App\Models\TbRiwayatBansos;
use App\Models\TbKartuKeluarga; // <--- Tambahkan Model KK
use App\Models\TbPenduduk;      // <--- Tambahkan Model Penduduk
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GeuchikDashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'geuchik') abort(403);

        // 1. STATISTIK POPULASI (BARU)
        $totalKK = TbKartuKeluarga::count();
        $totalPenduduk = TbPenduduk::where('status_mutasi', 'hidup')->count();

        // 2. Data untuk Notifikasi Pending
        $jumlahPending = TbProfilEkonomi::where('validasi_geuchik', 'pending')->count();
        
        // 3. Data untuk PIE CHART (Kemiskinan)
        $totalLayak = TbProfilEkonomi::where('rekomendasi_sistem', 'layak')->count();
        $totalMampu = TbProfilEkonomi::where('rekomendasi_sistem', '!=', 'layak')->count();

        // 4. Data untuk BAR CHART (Sebaran Bansos)
        $bansosStats = TbRiwayatBansos::select('jenis_bantuan', DB::raw('count(*) as total'))
                        ->groupBy('jenis_bantuan')
                        ->get();
        
        $bansosLabels = $bansosStats->pluck('jenis_bantuan');
        $bansosData = $bansosStats->pluck('total');

        return view('geuchik.dashboard', compact(
            'totalKK',         // <--- Kirim ke View
            'totalPenduduk',   // <--- Kirim ke View
            'jumlahPending', 
            'totalLayak', 
            'totalMampu',
            'bansosLabels',
            'bansosData'
        ));
    }
}