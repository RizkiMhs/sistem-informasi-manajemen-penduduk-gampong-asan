@extends('layouts.geuchik')

@section('title', 'Laporan Musdes')
@section('page_title', 'Arsip Laporan Musyawarah')

@section('content')

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-200 max-w-2xl mx-auto text-center">
        <div class="bg-emerald-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-emerald-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
        </div>
        
        <h2 class="text-2xl font-bold text-slate-800 mb-2">Laporan Hasil Validasi (Musdes)</h2>
        <p class="text-slate-500 mb-8 leading-relaxed">
            Dokumen ini berisi daftar warga yang telah <b>Anda Setujui</b> dan dinyatakan <b>Layak Dibantu</b> oleh sistem.
            Silakan unduh dokumen ini sebagai arsip resmi hasil Musyawarah Desa.
        </p>

        <a href="{{ route('geuchik.laporan.cetak') }}" target="_blank" class="inline-flex items-center justify-center gap-2 bg-emerald-600 text-white px-8 py-4 rounded-xl font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
            </svg>
            Download Dokumen PDF
        </a>

        <div class="mt-8 text-xs text-slate-400">
            *Data diperbarui secara real-time sesuai hasil validasi terakhir.
        </div>
    </div>

@endsection