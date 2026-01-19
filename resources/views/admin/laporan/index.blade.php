@extends('layouts.admin')

@section('title', 'Pusat Laporan')
@section('page_title', 'Cetak Laporan & Arsip')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
        <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mb-6 text-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
            </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-800 mb-2">Profil Keluarga (Per KK)</h3>
        <p class="text-slate-500 mb-6">Cetak lembar profil detail satu keluarga, termasuk data anggota, aset, dan foto rumah.</p>
        
        <form action="#" method="GET" id="formCetakKK">
            <label class="block text-sm font-bold text-slate-700 mb-2">Masukkan Nomor KK</label>
            <div class="flex gap-2">
                <input type="text" id="inputNoKK" class="w-full px-4 py-2 border rounded-xl" placeholder="Cari No KK..." required>
                <button type="button" onclick="cetakKK()" class="bg-blue-600 text-white px-4 py-2 rounded-xl font-bold hover:bg-blue-700">Cetak</button>
            </div>
        </form>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition">
        <div class="bg-emerald-100 w-16 h-16 rounded-full flex items-center justify-center mb-6 text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        <h3 class="text-xl font-bold text-slate-800 mb-2">Laporan Musdes (DTSEN)</h3>
        <p class="text-slate-500 mb-6">Rekapitulasi seluruh warga yang telah <b>Disetujui Geuchik</b> dan berstatus <b>Layak Dibantu</b>.</p>
        
        <a href="{{ route('admin.laporan.cetak_musdes') }}" target="_blank" class="block w-full text-center bg-emerald-600 text-white py-3 rounded-xl font-bold hover:bg-emerald-700 transition">
            Download PDF Musdes
        </a>
    </div>

</div>

<script>
    function cetakKK() {
        var no_kk = document.getElementById('inputNoKK').value;
        if(!no_kk) {
            alert('Harap isi Nomor KK!');
            return;
        }
        // Redirect ke URL cetak
        var url = "{{ url('/admin/laporan/cetak-kk') }}" + "/" + no_kk;
        window.open(url, '_blank');
    }
</script>

@endsection