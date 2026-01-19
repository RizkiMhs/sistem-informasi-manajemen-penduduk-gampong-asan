@extends('layouts.public')

@section('content')

<div class="max-w-3xl mx-auto px-4 py-16">
    
    <div class="text-center mb-10">
        <h2 class="text-3xl font-bold text-slate-900 mb-4">Cek Penerima Bantuan Sosial</h2>
        <p class="text-slate-500">Masukkan Nomor Induk Kependudukan (NIK) Anda untuk melihat status bantuan.</p>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-lg border border-slate-100 mb-10">
        <form action="{{ route('cek.bansos') }}" method="GET" class="flex flex-col md:flex-row gap-4">
            <input type="text" name="nik" class="flex-1 px-6 py-4 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-lg" placeholder="Masukkan 16 Digit NIK..." value="{{ $keyword ?? '' }}" required>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-xl font-bold text-lg transition shadow-lg shadow-blue-200">
                Cek Data
            </button>
        </form>
    </div>

    @if(isset($hasil))
        @if($hasil->count() > 0)
            <div class="space-y-4">
                <div class="flex items-center gap-2 mb-4">
                    <span class="h-3 w-3 bg-green-500 rounded-full animate-pulse"></span>
                    <h3 class="font-bold text-slate-700">Ditemukan {{ $hasil->count() }} Data Riwayat Bantuan</h3>
                </div>

                @foreach($hasil as $data)
                <div class="bg-white p-6 rounded-xl border border-l-4 border-l-blue-500 shadow-sm flex flex-col md:flex-row justify-between items-center gap-4">
                    <div class="flex-1">
                        <h4 class="font-bold text-lg text-slate-800">{{ $data->penduduk->nama_lengkap }}</h4>
                        <p class="text-sm text-slate-500 mb-2">NIK: {{ substr($data->nik, 0, 10) }}******</p>
                        <span class="inline-block bg-slate-100 px-3 py-1 rounded text-xs font-bold text-slate-600">
                            Tahun Anggaran: {{ $data->tahun_anggaran }}
                        </span>
                    </div>
                    
                    <div class="text-center md:text-right">
                        <div class="text-xs text-slate-400 font-bold uppercase mb-1">Jenis Bantuan</div>
                        <div class="text-2xl font-bold text-blue-600 mb-2">{{ $data->jenis_bantuan }}</div>
                        
                        @if($data->status_aktif == 'aktif')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                STATUS: AKTIF
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">
                                STATUS: TIDAK AKTIF
                            </span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-10 bg-slate-50 rounded-2xl border border-slate-200 border-dashed">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-slate-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="text-lg font-bold text-slate-700">Data Tidak Ditemukan</h3>
                <p class="text-slate-500 max-w-md mx-auto mt-2">
                    NIK <b>{{ $keyword }}</b> tidak terdaftar sebagai penerima bantuan sosial di sistem kami.
                </p>
            </div>
        @endif
    @endif

</div>

@endsection