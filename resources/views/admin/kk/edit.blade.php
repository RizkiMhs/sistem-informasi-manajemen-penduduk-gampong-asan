@extends('layouts.admin')

@section('title', 'Edit Kartu Keluarga')
@section('page_title', 'Perbarui Data KK')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        
        <form action="{{ route('admin.kk.update', $kk->no_kk) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kartu Keluarga (16 Digit)</label>
                <input type="number" name="no_kk" value="{{ old('no_kk', $kk->no_kk) }}" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 bg-slate-50" required>
                <p class="text-xs text-slate-400 mt-1">*Mengubah No KK akan mengubah data penduduk di dalamnya juga (jika relasi database diset cascade).</p>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kepala Keluarga</label>
                <input type="text" name="nama_kepala_keluarga" value="{{ old('nama_kepala_keluarga', $kk->nama_kepala_keluarga) }}" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Alamat / Dusun</label>
                    <select name="alamat_dusun" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                        <option value="Dusun Mawar" {{ $kk->alamat_dusun == 'Dusun Mawar' ? 'selected' : '' }}>Dusun Mawar</option>
                        <option value="Dusun Melati" {{ $kk->alamat_dusun == 'Dusun Melati' ? 'selected' : '' }}>Dusun Melati</option>
                        <option value="Dusun Anggrek" {{ $kk->alamat_dusun == 'Dusun Anggrek' ? 'selected' : '' }}>Dusun Anggrek</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">RT / RW</label>
                    <input type="text" name="rt_rw" value="{{ old('rt_rw', $kk->rt_rw) }}" class="w-full px-4 py-2 border rounded-xl" placeholder="Contoh: 001/002" required>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.kk.index') }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 font-bold shadow-lg shadow-yellow-200">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection