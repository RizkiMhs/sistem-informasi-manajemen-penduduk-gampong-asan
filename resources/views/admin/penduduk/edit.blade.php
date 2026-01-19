@extends('layouts.admin')

@section('title', 'Edit Data Penduduk')
@section('page_title', 'Perbarui Data Warga')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        
        <form action="{{ route('admin.penduduk.update', $penduduk->nik) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-5">
                <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">NIK</label>
                        
                        <input type="number" 
                            name="nik" 
                            value="{{ old('nik', $penduduk->nik) }}" 
                            class="w-full px-4 py-2 border rounded-xl bg-slate-200 text-slate-500 cursor-not-allowed focus:outline-none" 
                            readonly
                            title="NIK tidak dapat diubah karena terhubung dengan data lain">
                            
                        <p class="text-xs text-red-400 mt-1 italic">*NIK tidak dapat diubah.</p>
                </div>
                <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">No. KK (Kepala Keluarga)</label>
                        
                        <input type="text" 
                            value="{{ $penduduk->no_kk }} - {{ $penduduk->kartuKeluarga->nama_kepala_keluarga ?? '' }}" 
                            class="w-full px-4 py-2 border rounded-xl bg-slate-200 text-slate-500 cursor-not-allowed focus:outline-none" 
                            readonly
                            title="Nomor KK tidak dapat diubah di menu ini">
                        
                        <input type="hidden" name="no_kk" value="{{ $penduduk->no_kk }}">
                        
                        <p class="text-xs text-slate-400 mt-1 italic">*Untuk pindah KK, silakan hapus dan input ulang</p>
                </div>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $penduduk->nama_lengkap) }}" class="w-full px-4 py-2 border rounded-xl" required>
            </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Lahir</label>
                    <input type="date" name="tgl_lahir" value="{{ $penduduk->tgl_lahir }}" class="w-full px-4 py-2 border rounded-xl" required>
                </div>
           

            <div class="grid grid-cols-2 gap-6 mb-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="w-full px-4 py-2 border rounded-xl">
                        <option value="L" {{ $penduduk->jenis_kelamin == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ $penduduk->jenis_kelamin == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status Hubungan</label>
                    <select name="status_hubungan" class="w-full px-4 py-2 border rounded-xl">
                        <option value="Kepala Keluarga" {{ $penduduk->status_hubungan == 'Kepala Keluarga' ? 'selected' : '' }}>Kepala Keluarga</option>
                        <option value="Istri" {{ $penduduk->status_hubungan == 'Istri' ? 'selected' : '' }}>Istri</option>
                        <option value="Anak" {{ $penduduk->status_hubungan == 'Anak' ? 'selected' : '' }}>Anak</option>
                        <option value="Famili Lain" {{ $penduduk->status_hubungan == 'Famili Lain' ? 'selected' : '' }}>Famili Lain</option>
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Status Mutasi</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status_mutasi" value="hidup" {{ $penduduk->status_mutasi == 'hidup' ? 'checked' : '' }}>
                        <span>Hidup (Aktif)</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status_mutasi" value="meninggal" {{ $penduduk->status_mutasi == 'meninggal' ? 'checked' : '' }}>
                        <span>Meninggal</span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status_mutasi" value="pindah" {{ $penduduk->status_mutasi == 'pindah' ? 'checked' : '' }}>
                        <span>Pindah Keluar</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.penduduk.index') }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 font-bold shadow-lg shadow-yellow-200">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection