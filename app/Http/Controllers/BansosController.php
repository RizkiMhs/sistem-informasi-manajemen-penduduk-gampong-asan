<?php

namespace App\Http\Controllers;

use App\Models\TbRiwayatBansos;
use App\Models\TbPenduduk;
use Illuminate\Http\Request;

class BansosController extends Controller
{
    // 1. Tampilkan Daftar Penerima Bansos
    public function index()
    {
        // Ambil data bansos beserta info penduduknya
        $bansos = TbRiwayatBansos::with('penduduk')->latest()->paginate(10);
        return view('admin.bansos.index', compact('bansos'));
    }

    // 2. Form Tambah Penerima
    public function create()
    {
        // Kita butuh daftar penduduk untuk dipilih
        // Ambil hanya yang statusnya 'hidup'
        $penduduk = TbPenduduk::where('status_mutasi', 'hidup')->orderBy('nama_lengkap')->get();
        return view('admin.bansos.create', compact('penduduk'));
    }

    // 3. Simpan Data
    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|exists:tb_penduduk,nik',
            'jenis_bantuan' => 'required|string',
            'tahun_anggaran' => 'required|digits:4',
            'status_aktif' => 'required',
        ]);

        TbRiwayatBansos::create($request->all());

        return redirect()->route('admin.bansos.index')->with('success', 'Data penerima bantuan berhasil ditambahkan.');
    }

    // 4. Hapus Data
    public function destroy($id)
    {
        TbRiwayatBansos::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Riwayat bantuan dihapus.');
    }
}