@extends('layouts.admin')

@section('title', 'Tambah Anggota Keluarga')
@section('page_title', 'Input Data Warga')

@section('content')

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-lg font-bold text-slate-800 mb-6 border-b pb-4">Biodata Penduduk</h3>

            <form action="{{ route('admin.penduduk.store') }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">No. Kartu Keluarga</label>
                    <input type="text" name="no_kk" class="w-full px-4 py-2 bg-slate-100 border rounded-xl text-slate-500 cursor-not-allowed" value="{{ $no_kk }}" readonly>
                    <p class="text-xs text-slate-400 mt-1">*Otomatis terisi dari halaman sebelumnya.</p>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">NIK (16 Digit)</label>
                    <input type="number" name="nik" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 @error('nik') border-red-500 @enderror" placeholder="Nomor Induk Kependudukan" required>
                    @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" placeholder="Sesuai KTP" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Lahir</label>
                        <input type="date" name="tgl_lahir" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 bg-white" required>
                            <option value="">-- Pilih --</option>
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Ibu Kandung</label>
                        <input type="text" name="nama_ibu_kandung" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" placeholder="Penting untuk Bansos" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Pekerjaan</label>
                        <input type="text" name="pekerjaan" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" placeholder="Cth: Petani / Mahasiswa" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status Keberadaan</label>
                    <select name="status_mutasi" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 bg-white" required>
                        <option value="hidup" selected>Hidup (Tinggal Tetap)</option>
                        <option value="pindah">Pindah Keluar</option>
                        <option value="mati">Meninggal Dunia</option>
                    </select>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.kk.show', $no_kk) }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-lg shadow-blue-200">Simpan Anggota</button>
                </div>
            </form>
        </div>
    </div>

@endsection