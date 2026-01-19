@extends('layouts.admin')

@section('title', 'Tambah KK Baru')
@section('page_title', 'Input Kartu Keluarga')

@section('content')

    <div class="max-w-2xl mx-auto">
        <a href="{{ route('admin.kk.index') }}" class="text-slate-500 hover:text-blue-600 text-sm mb-4 inline-block">&larr; Kembali ke Daftar</a>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
            <h3 class="text-lg font-bold text-slate-800 mb-6 border-b pb-4">Form Data KK</h3>

            <form action="{{ route('admin.kk.store') }}" method="POST">
                @csrf
                
                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nomor Kartu Keluarga (16 Digit)</label>
                    <input type="number" name="no_kk" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none @error('no_kk') border-red-500 @enderror" placeholder="Contoh: 110101..." value="{{ old('no_kk') }}" required>
                    @error('no_kk')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kepala Keluarga</label>
                    <input type="text" name="nama_kepala_keluarga" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Nama lengkap sesuai KTP" value="{{ old('nama_kepala_keluarga') }}" required>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Alamat / Dusun</label>
                        <input type="text" name="alamat_dusun" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="Nama Dusun" value="{{ old('alamat_dusun') }}" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">RT / RW</label>
                        <input type="text" name="rt_rw" class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-blue-500 focus:outline-none" placeholder="001/002" value="{{ old('rt_rw') }}" required>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="reset" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Reset</button>
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-lg shadow-blue-200">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

@endsection