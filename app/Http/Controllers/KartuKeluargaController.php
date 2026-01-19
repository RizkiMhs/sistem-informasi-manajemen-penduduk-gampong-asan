<?php

namespace App\Http\Controllers;

use App\Models\TbKartuKeluarga;
use Illuminate\Http\Request;
// Tambahkan use di paling atas
use App\Imports\KartuKeluargaImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\Rule;

class KartuKeluargaController extends Controller
{
    // 1. Tampilkan Daftar KK
    public function index(Request $request)
    {
        $query = TbKartuKeluarga::latest('tgl_input');

        // Logika Pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_kk', 'like', "%{$search}%")
                  ->orWhere('nama_kepala_keluarga', 'like', "%{$search}%");
            });
        }

        $kartuKeluarga = $query->paginate(10);
        return view('admin.kk.index', compact('kartuKeluarga'));
    }

    // 2. Tampilkan Form Tambah
    public function create()
    {
        return view('admin.kk.create');
    }

    // 3. Proses Simpan Data
    public function store(Request $request)
    {
        // Validasi Input Sesuai Database
        $request->validate([
            'no_kk' => 'required|numeric|digits:16|unique:tb_kartu_keluarga,no_kk',
            'nama_kepala_keluarga' => 'required|string|max:100',
            'alamat_dusun' => 'required|string|max:50',
            'rt_rw' => 'required|string|max:10',
        ], [
            'no_kk.unique' => 'Nomor KK ini sudah terdaftar!',
            'no_kk.digits' => 'Nomor KK harus 16 digit angka.',
        ]);

        // Simpan ke Database
        TbKartuKeluarga::create([
            'no_kk' => $request->no_kk,
            'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
            'alamat_dusun' => $request->alamat_dusun,
            'rt_rw' => $request->rt_rw,
            'tgl_input' => now(),
        ]);

        return redirect()->route('admin.kk.index')->with('success', 'Data KK berhasil ditambahkan!');
    }
    // 5. Tampilkan Detail KK & Anggotanya
    public function show($no_kk)
    {
        // Ambil data KK beserta relasi 'anggota' (penduduk)
        // Pastikan Model TbKartuKeluarga sudah punya fungsi anggota() seperti di Fase 1
        $kk = TbKartuKeluarga::with('anggota')->where('no_kk', $no_kk)->firstOrFail();
        
        return view('admin.kk.show', compact('kk'));
    }

    // 4. Hapus Data
    public function destroy($no_kk)
    {
        $kk = TbKartuKeluarga::where('no_kk', $no_kk)->firstOrFail();
        $kk->delete();

        return redirect()->route('admin.kk.index')->with('success', 'Data KK berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,csv'
        ]);

        // 1. Inisialisasi Class Import
        $importer = new KartuKeluargaImport;

        // 2. Jalankan Import
        Excel::import($importer, $request->file('file'));

        // 3. Cek Apakah Ada Error yang Dicatat?
        if (count($importer->getErrors()) > 0) {
            // Jika ada error, kembalikan dengan pesan error (Flash Session)
            return redirect()->back()->with('import_errors', $importer->getErrors())->with('warning', 'Beberapa data gagal diimport.');
        }

        return redirect()->back()->with('success', 'Semua data Excel berhasil diimport!');
    }

    // 1. Tampilkan Form Edit
    public function edit($no_kk)
    {
        $kk = TbKartuKeluarga::findOrFail($no_kk);
        return view('admin.kk.edit', compact('kk'));
    }

    // 2. Simpan Perubahan
    public function update(Request $request, $no_kk)
    {
        $request->validate([
            // Validasi unik tapi kecualikan data ini sendiri (ignore)
            'no_kk' => ['required', 'numeric', 'digits:16', Rule::unique('tb_kartu_keluarga', 'no_kk')->ignore($no_kk, 'no_kk')],
            'nama_kepala_keluarga' => 'required|string|max:100',
            'alamat_dusun' => 'required|string',
            'rt_rw' => 'required|string',
        ]);

        $kk = TbKartuKeluarga::findOrFail($no_kk);
        
        $kk->update([
            'no_kk' => $request->no_kk,
            'nama_kepala_keluarga' => $request->nama_kepala_keluarga,
            'alamat_dusun' => $request->alamat_dusun,
            'rt_rw' => $request->rt_rw,
        ]);

        return redirect()->route('admin.kk.index')->with('success', 'Data Kartu Keluarga berhasil diperbarui.');
    }
}