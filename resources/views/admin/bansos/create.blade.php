@extends('layouts.admin')

@section('title', 'Input Bansos')
@section('page_title', 'Tambah Penerima Bantuan')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.bansos.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Pilih Warga</label>
                <select name="nik" class="w-full px-4 py-2 border rounded-xl bg-white focus:ring-2 focus:ring-blue-500" required>
                    <option value="">-- Cari Nama Warga --</option>
                    @foreach($penduduk as $p)
                        <option value="{{ $p->nik }}">{{ $p->nama_lengkap }} - {{ $p->nik }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-slate-400 mt-1">*Hanya warga berstatus 'Hidup' yang muncul.</p>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Jenis Bantuan</label>
                    <select name="jenis_bantuan" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                        <option value="PKH">PKH (Program Keluarga Harapan)</option>
                        <option value="BPNT">BPNT (Sembako)</option>
                        <option value="BLT">BLT Dana Desa</option>
                        <option value="PBI-JK">PBI Jaminan Kesehatan</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Anggaran</label>
                    <input type="number" name="tahun_anggaran" class="w-full px-4 py-2 border rounded-xl" value="{{ date('Y') }}" required>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Status Penyaluran</label>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status_aktif" value="aktif" checked class="text-blue-600 focus:ring-blue-500">
                        <span>Aktif (Sedang Menerima)</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="radio" name="status_aktif" value="nonaktif" class="text-slate-600 focus:ring-slate-500">
                        <span>Non-Aktif (Sudah Berhenti)</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.bansos.index') }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-lg shadow-blue-200">Simpan Data</button>
            </div>
        </form>
    </div>
</div>
@endsection