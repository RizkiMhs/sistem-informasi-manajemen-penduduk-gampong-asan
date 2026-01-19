<?php

namespace App\Http\Controllers;

use App\Models\TbPenduduk;
use Illuminate\Http\Request;
use App\Models\TbKartuKeluarga;
use Illuminate\Validation\Rule;

class PendudukController extends Controller
{
    // Tambahkan di dalam class PendudukController
    public function index(Request $request)
    {
        // Fitur Pencarian Sederhana
        $query = TbPenduduk::with('kartuKeluarga');

        if ($request->has('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%')
                  ->orWhere('nik', 'like', '%' . $request->search . '%');
        }

        $penduduk = $query->latest()->paginate(15);
        
        return view('admin.penduduk.index', compact('penduduk'));
    }
    // 1. Form Tambah Penduduk
    // Menerima parameter no_kk agar form otomatis terisi
    public function create(Request $request)
    {
        $no_kk = $request->query('no_kk');
        return view('admin.penduduk.create', compact('no_kk'));
    }

    // 2. Proses Simpan Penduduk
    public function store(Request $request)
    {
        // Validasi [cite: 74]
        $request->validate([
            'nik' => 'required|digits:16|unique:tb_penduduk,nik',
            'no_kk' => 'required|exists:tb_kartu_keluarga,no_kk',
            'nama_lengkap' => 'required|string|max:100',
            'tgl_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ibu_kandung' => 'required|string|max:100',
            'pekerjaan' => 'required|string|max:50',
            'status_mutasi' => 'required|in:hidup,mati,pindah',
        ]);

        TbPenduduk::create($request->all());

        // Redirect kembali ke halaman Detail KK, bukan ke index penduduk
        return redirect()->route('admin.kk.show', $request->no_kk)
                         ->with('success', 'Anggota keluarga berhasil ditambahkan!');
    }

    // 3. Hapus Penduduk
    public function destroy($nik)
    {
        $penduduk = TbPenduduk::findOrFail($nik);
        $no_kk_asal = $penduduk->no_kk; // Simpan no kk dulu sebelum dihapus untuk redirect
        $penduduk->delete();

        return redirect()->route('admin.kk.show', $no_kk_asal)
                         ->with('success', 'Data penduduk berhasil dihapus.');
    }

    public function edit($nik)
    {
        $penduduk = TbPenduduk::findOrFail($nik);
        $listKK = TbKartuKeluarga::select('no_kk', 'nama_kepala_keluarga')->get(); // Untuk pilihan jika ingin pindah KK
        return view('admin.penduduk.edit', compact('penduduk', 'listKK'));
    }

    public function update(Request $request, $nik)
    {
        // 1. Validasi (Hapus 'no_kk' dari validasi jika Anda mau, atau biarkan saja karena ada hidden input)
        $request->validate([
            'nama_lengkap' => 'required|string',
            // 'no_kk' => ... (Bisa dihapus atau dibiarkan)
            'jenis_kelamin' => 'required|in:L,P',
            'tgl_lahir' => 'required|date',
            'status_hubungan' => 'required|string',
            'status_mutasi' => 'required',
        ]);

        $penduduk = TbPenduduk::findOrFail($nik);

        // 2. MODIFIKASI DISINI:
        // Kecualikan 'nik' DAN 'no_kk' agar tidak ikut ter-update
        $data = $request->except(['nik', 'no_kk']); 

        // 3. Update data
        $penduduk->update($data);

        return redirect()->route('admin.penduduk.index')->with('success', 'Data penduduk berhasil diperbarui.');
    }
}