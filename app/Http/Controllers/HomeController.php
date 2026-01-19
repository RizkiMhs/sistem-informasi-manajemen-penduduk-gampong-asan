<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TbPenduduk;
use App\Models\TbKartuKeluarga;
use App\Models\TbRiwayatBansos;

class HomeController extends Controller
{
    // 1. Halaman Depan (Landing Page)
    public function index()
    {
        // Ambil Data Statistik Real-time
        $stats = [
            'penduduk' => TbPenduduk::where('status_mutasi', 'hidup')->count(),
            'kk'       => TbKartuKeluarga::count(),
            'bansos'   => TbRiwayatBansos::where('status_aktif', 'aktif')->count(),
        ];

        return view('welcome', compact('stats'));
    }

    // 2. Fitur Cek Bansos (Pencarian)
    public function cekBansos(Request $request)
    {
        $keyword = $request->input('nik');
        $hasil = null;

        if ($keyword) {
            // Cari NIK di tabel Riwayat Bansos
            // Mengambil data bansos beserta info penduduknya
            $hasil = TbRiwayatBansos::with('penduduk')
                        ->where('nik', $keyword)
                        ->get();
        }

        return view('public.cek-bansos', compact('hasil', 'keyword'));
    }
}