<?php

namespace App\Http\Controllers;

use App\Models\TbProfilEkonomi;
use App\Models\TbKartuKeluarga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilEkonomiController extends Controller
{
    public function index()
    {
        // Tampilkan semua data profil ekonomi
        $profil = TbProfilEkonomi::with('kartuKeluarga')->latest()->paginate(10);
        return view('admin.profil.index', compact('profil'));
    }
    // 1. Tampilkan Form Input Profil
    public function create($no_kk)
    {
        // Cek apakah KK ini sudah punya profil?
        $cekProfil = TbProfilEkonomi::where('no_kk', $no_kk)->first();
        if ($cekProfil) {
            return redirect()->back()->with('error', 'KK ini sudah memiliki data Profil Ekonomi!');
        }

        $kk = TbKartuKeluarga::findOrFail($no_kk);
        return view('admin.profil.create', compact('kk'));
    }

    // 2. Proses Simpan & Hitung Skor Otomatis
    public function store(Request $request)
    {
        $request->validate([
            'no_kk' => 'required|exists:tb_kartu_keluarga,no_kk',
            'jumlah_pendapatan_bulanan' => 'required|numeric|min:0',
            'jenis_lantai' => 'required',
            'jenis_dinding' => 'required',
            'sumber_air' => 'required',
            'aset_kendaraan' => 'required',
            'foto_rumah_depan' => 'required|image|max:2048', // Max 2MB
            'foto_rumah_dalam' => 'nullable|image|max:2048',
        ]);

        // A. LOGIKA SCORING KEMISKINAN (Bobot Sederhana)
        // Semakin besar nilai, semakin miskin/prioritas
        $skor = 0;

        // Kriteria Lantai
        if ($request->jenis_lantai == 'tanah') $skor += 5;
        elseif ($request->jenis_lantai == 'semen') $skor += 3;
        else $skor += 1; // Keramik

        // Kriteria Dinding
        if ($request->jenis_dinding == 'bambu') $skor += 5;
        elseif ($request->jenis_dinding == 'kayu') $skor += 3;
        else $skor += 1; // Tembok

        // Kriteria Kendaraan (Aset)
        if ($request->aset_kendaraan == 'tidak_ada') $skor += 5;
        elseif ($request->aset_kendaraan == 'motor') $skor += 3;
        else $skor += 1; // Mobil

        // Kriteria Pendapatan Bulanan
        if ($request->jumlah_pendapatan_bulanan < 1000000) $skor += 5;
        elseif ($request->jumlah_pendapatan_bulanan <= 3000000) $skor += 3;
        else $skor += 1; // > 3 juta

        // Tentukan Rekomendasi Sistem
        // Misal: Jika skor >= 10 maka "Layak" dapat bantuan
        $rekomendasi = ($skor >= 10) ? 'layak' : 'tidak_layak';

        // B. UPLOAD FOTO
        $pathDepan = $request->file('foto_rumah_depan')->store('foto-rumah', 'public');
        $pathDalam = null;
        if ($request->hasFile('foto_rumah_dalam')) {
            $pathDalam = $request->file('foto_rumah_dalam')->store('foto-rumah', 'public');
        }

        // C. SIMPAN KE DATABASE
        TbProfilEkonomi::create([
            'no_kk' => $request->no_kk,
            'jumlah_pendapatan_bulanan' => $request->jumlah_pendapatan_bulanan,
            'jenis_lantai' => $request->jenis_lantai,
            'jenis_dinding' => $request->jenis_dinding,
            'sumber_air' => $request->sumber_air,
            'aset_kendaraan' => $request->aset_kendaraan,
            'foto_rumah_depan' => $pathDepan,
            'foto_rumah_dalam' => $pathDalam,
            'skor_kemiskinan' => $skor,
            'rekomendasi_sistem' => $rekomendasi,
            'validasi_geuchik' => 'pending' // Default pending menunggu Geuchik
        ]);

        return redirect()->route('admin.kk.show', $request->no_kk)
                         ->with('success', 'Profil Ekonomi berhasil disimpan! Skor: '.$skor.' ('.$rekomendasi.')');
    }
}