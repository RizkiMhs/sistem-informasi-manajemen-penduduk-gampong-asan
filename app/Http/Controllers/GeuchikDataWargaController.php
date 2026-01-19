<?php

namespace App\Http\Controllers;

use App\Models\TbKartuKeluarga;
use Illuminate\Http\Request;

class GeuchikDataWargaController extends Controller
{
    // 1. HALAMAN DEPAN: DAFTAR KK
    public function index(Request $request)
    {
        // Ambil Data KK, beserta Profil Ekonominya (untuk liat status miskin/mampu)
        $query = TbKartuKeluarga::with(['profilEkonomi', 'anggota']);

        // Fitur Pencarian (Cari No KK atau Nama Kepala)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('no_kk', 'like', "%{$search}%")
                  ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%");
        }

        $keluarga = $query->latest('tgl_input')->paginate(10);

        return view('geuchik.warga.index', compact('keluarga'));
    }

    // 2. HALAMAN DETAIL: LIHAT ANGGOTA & BANSOS
    public function show($no_kk)
    {
        // Ambil KK + Profil Ekonomi + Anggota + Cek Riwayat Bansos tiap anggota
        $kk = TbKartuKeluarga::with(['profilEkonomi', 'anggota.riwayatBansos'])
                ->where('no_kk', $no_kk)
                ->firstOrFail();

        return view('geuchik.warga.show', compact('kk'));
    }
}