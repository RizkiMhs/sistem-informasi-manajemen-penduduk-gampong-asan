@extends('layouts.geuchik')

@section('title', 'Dashboard Pimpinan')
@section('page_title', 'Ringkasan Eksekutif')

@section('content')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="bg-gradient-to-r from-emerald-600 to-teal-700 rounded-2xl p-6 text-white shadow-lg mb-8 relative overflow-hidden">
        <div class="relative z-10">
            <h3 class="text-2xl font-bold mb-1">Selamat Datang, Pak Geuchik!</h3>
            <p class="text-emerald-100 opacity-90">Pantau kondisi sosial ekonomi warga dan validasi usulan bantuan di sini.</p>
        </div>
        <svg class="absolute right-0 bottom-0 h-full w-48 text-white opacity-10 transform translate-x-10" fill="currentColor" viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="40" />
        </svg>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm font-medium mb-1">Total Penduduk</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($totalPenduduk) }} <span class="text-sm font-normal text-slate-400">Jiwa</span></h3>
            </div>
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex items-center justify-between">
            <div>
                <p class="text-slate-500 text-sm font-medium mb-1">Kepala Keluarga</p>
                <h3 class="text-3xl font-bold text-slate-800">{{ number_format($totalKK) }} <span class="text-sm font-normal text-slate-400">KK</span></h3>
            </div>
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-slate-700">Persentase Kemiskinan</h3>
                <span class="text-xs font-semibold bg-slate-100 px-2 py-1 rounded text-slate-500">Real-time</span>
            </div>
            <div class="h-64 flex items-center justify-center">
                @if($totalLayak + $totalMampu > 0)
                    <canvas id="chartKemiskinan"></canvas>
                @else
                    <div class="text-center text-slate-400">
                        <p class="text-sm">Belum ada data Profil Ekonomi yang diinput.</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 flex flex-col">
           <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-slate-700">Menunggu Persetujuan Anda</h3>
                @if(isset($jumlahPending) && $jumlahPending > 0)
                    <span class="h-2 w-2 bg-red-500 rounded-full animate-pulse"></span>
                @endif
            </div>

            <div class="flex-1 flex flex-col items-center justify-center py-6">
                <p class="text-6xl font-extrabold text-emerald-600 mb-2">
                    {{ $jumlahPending ?? 0 }}
                </p>
                <p class="text-slate-500 font-medium mb-6">Usulan warga yang perlu divalidasi</p>
                
                <a href="{{ route('geuchik.validasi.index') }}" class="px-6 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 font-semibold flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Buka Halaman Validasi
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <h3 class="font-bold text-slate-700 mb-4">Sebaran Penerima Bantuan Sosial</h3>
        <div class="h-64 w-full">
            @if(count($bansosLabels) > 0)
                <canvas id="chartBansos"></canvas>
            @else
                <div class="h-full flex items-center justify-center border-2 border-dashed border-slate-200 rounded-xl text-slate-400">
                    <p class="text-sm">Belum ada data Bantuan Sosial yang diinput.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // ... (Kode Javascript Chart.js Anda biarkan tetap seperti sebelumnya) ...
        // --- 1. CONFIG PIE CHART (KEMISKINAN) ---
        @if($totalLayak + $totalMampu > 0)
        const ctxPie = document.getElementById('chartKemiskinan');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: ['Layak Dibantu (Miskin)', 'Mampu / Sejahtera'],
                datasets: [{
                    data: [{{ $totalLayak }}, {{ $totalMampu }}],
                    backgroundColor: ['#ef4444', '#10b981'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
        @endif

        // --- 2. CONFIG BAR CHART (BANSOS) ---
        @if(count($bansosLabels) > 0)
        const ctxBar = document.getElementById('chartBansos');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: {!! json_encode($bansosLabels) !!}, 
                datasets: [{
                    label: 'Jumlah Penerima (KK)',
                    data: {!! json_encode($bansosData) !!},
                    backgroundColor: '#3b82f6',
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                },
                plugins: { legend: { display: false } }
            }
        });
        @endif
    </script>

@endsection