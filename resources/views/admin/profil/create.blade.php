@extends('layouts.admin')

@section('title', 'Input Profil Ekonomi')
@section('page_title', 'Survey Ekonomi Warga')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        
        <div class="border-b border-slate-100 pb-4 mb-6">
            <h3 class="text-lg font-bold text-slate-800">Formulir DTSEN (Data Terpadu Sosial Ekonomi)</h3>
            <p class="text-slate-500 text-sm">Target Keluarga: <span class="font-bold text-blue-600">{{ $kk->nama_kepala_keluarga }} ({{ $kk->no_kk }})</span></p>
        </div>

        <form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="no_kk" value="{{ $kk->no_kk }}">

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Estimasi Pendapatan Bulanan (Rp)</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-slate-500 font-bold sm:text-sm">Rp</span>
                    </div>
                    <input type="number" 
                        name="jumlah_pendapatan_bulanan" 
                        class="w-full pl-10 pr-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" 
                        placeholder="Contoh: 1500000"
                        min="0"
                        required>
                </div>
                <p class="text-xs text-slate-400 mt-1">*Masukkan angka saja tanpa titik/koma.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div>
                    <h4 class="font-bold text-slate-700 mb-4 bg-slate-50 p-2 rounded">A. Kondisi Rumah</h4>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Lantai Terluas</label>
                        <select name="jenis_lantai" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                            <option value="keramik">Keramik / Granit (Skor Rendah)</option>
                            <option value="semen">Semen / Plester (Skor Sedang)</option>
                            <option value="tanah">Tanah (Skor Tinggi)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Dinding Terluas</label>
                        <select name="jenis_dinding" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                            <option value="tembok">Tembok Beton (Skor Rendah)</option>
                            <option value="kayu">Kayu / Papan (Skor Sedang)</option>
                            <option value="bambu">Bambu / Bilik (Skor Tinggi)</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Sumber Air Minum</label>
                        <input type="text" name="sumber_air" class="w-full px-4 py-2 border rounded-xl" placeholder="Cth: Sumur Bor / PDAM" required>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-slate-700 mb-4 bg-slate-50 p-2 rounded">B. Aset & Dokumentasi</h4>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Kepemilikan Kendaraan</label>
                        <select name="aset_kendaraan" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                            <option value="mobil">Memiliki Mobil</option>
                            <option value="motor">Hanya Motor</option>
                            <option value="tidak_ada">Tidak Punya Kendaraan</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Foto Rumah (Tampak Depan)</label>
                        <input type="file" name="foto_rumah_depan" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept="image/*" required>
                        <p class="text-xs text-slate-400 mt-1">*Wajib diisi. Max 2MB.</p>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Foto Rumah (Bagian Dalam)</label>
                        <input type="file" name="foto_rumah_dalam" class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" accept="image/*">
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-slate-100 mt-6">
                <a href="{{ route('admin.kk.show', $kk->no_kk) }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-lg shadow-blue-200">Simpan & Hitung Skor</button>
            </div>
        </form>
    </div>
</div>
@endsection