@extends('layouts.public')

@section('content')

    <div class="bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 text-white py-24 md:py-32 relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-blue-500 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-72 h-72 bg-indigo-500 rounded-full opacity-20 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 relative z-10 text-center">
            <span class="bg-blue-800/50 border border-blue-700 text-blue-200 text-xs font-bold px-4 py-1.5 rounded-full mb-6 inline-block">Sistem Informasi Terpadu</span>
            <h1 class="text-4xl md:text-6xl font-extrabold mb-6 tracking-tight leading-tight">
                Transparansi Data<br>Untuk <span class="text-blue-300">Gampong Asan</span>
            </h1>
            <p class="text-lg text-blue-100 mb-10 max-w-2xl mx-auto leading-relaxed">
                Platform digital untuk pengelolaan data kependudukan, profil sosial ekonomi, dan transparansi bantuan sosial desa.
            </p>
            <div class="flex justify-center gap-4">
                <a href="{{ route('cek.bansos') }}" class="px-8 py-4 bg-white text-blue-900 rounded-full font-bold hover:bg-blue-50 transition shadow-lg shadow-blue-900/50">Cek Bantuan Sosial</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 -mt-16 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 mx-auto bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800 mb-1">{{ number_format($stats['penduduk']) }}</h3>
                <p class="text-slate-500 font-medium">Penduduk Terdaftar</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 mx-auto bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800 mb-1">{{ number_format($stats['kk']) }}</h3>
                <p class="text-slate-500 font-medium">Kepala Keluarga</p>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100 text-center hover:-translate-y-1 transition duration-300">
                <div class="w-14 h-14 mx-auto bg-orange-100 text-orange-600 rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" /></svg>
                </div>
                <h3 class="text-4xl font-extrabold text-slate-800 mb-1">{{ number_format($stats['bansos']) }}</h3>
                <p class="text-slate-500 font-medium">Penerima Bantuan</p>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 py-20 text-center">
        <h2 class="text-2xl font-bold text-slate-800 mb-4">Tentang SIPADES Gampong Asan</h2>
        <p class="text-slate-600 leading-relaxed">
            Sistem Informasi Pengelolaan Aset dan Data Ekonomi Sosial (SIPADES) adalah inisiatif digital Gampong Asan untuk mewujudkan tata kelola data desa yang akurat, transparan, dan akuntabel. Sistem ini membantu pemerintah gampong dalam memetakan kondisi sosial ekonomi warga agar penyaluran bantuan tepat sasaran.
        </p>
    </div>

@endsection