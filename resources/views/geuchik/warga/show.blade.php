@extends('layouts.geuchik')

@section('title', 'Detail Keluarga')
@section('page_title', 'Detail Anggota & Status Bantuan')

@section('content')

    <div class="mb-6">
        <a href="{{ route('geuchik.warga.index') }}" class="text-slate-500 hover:text-emerald-600 font-bold text-sm flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
            <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2">Informasi Kartu Keluarga</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500 text-xs uppercase font-bold">No. KK</p>
                    <p class="text-slate-800 font-mono text-lg">{{ $kk->no_kk }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase font-bold">Kepala Keluarga</p>
                    <p class="text-slate-800 font-bold text-lg">{{ $kk->nama_kepala_keluarga }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase font-bold">Alamat</p>
                    <p class="text-slate-800">{{ $kk->alamat_dusun }}</p>
                </div>
                <div>
                    <p class="text-slate-500 text-xs uppercase font-bold">RT / RW</p>
                    <p class="text-slate-800">{{ $kk->rt_rw }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 flex flex-col justify-center items-center text-center">
            <p class="text-slate-500 text-xs font-bold uppercase mb-2">Status Sosial Ekonomi (DTSEN)</p>
            
            @if($kk->profilEkonomi)
                <h2 class="text-4xl font-extrabold text-slate-800 mb-2">{{ $kk->profilEkonomi->skor_kemiskinan }}</h2>
                <p class="text-xs text-slate-400 mb-4">Skor Kemiskinan</p>

                @if($kk->profilEkonomi->rekomendasi_sistem == 'layak')
                    <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-bold border border-red-200">
                        LAYAK DIBANTU
                    </span>
                @else
                    <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-bold border border-green-200">
                        MAMPU / SEJAHTERA
                    </span>
                @endif
            @else
                <div class="text-slate-400 italic">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    Data Survei Belum Ada
                </div>
            @endif
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200 mb-8">
        <h3 class="text-lg font-bold text-slate-800 mb-4 border-b pb-2">Dokumentasi Rumah (Survei DTSEN)</h3>
        
        @if($kk->profilEkonomi)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <p class="text-xs font-bold text-slate-500 uppercase">Tampak Depan</p>
                    @if($kk->profilEkonomi->foto_rumah_depan)
                        <div class="aspect-video w-full rounded-xl overflow-hidden border border-slate-200 shadow-sm relative group">
                            <img src="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_depan) }}" 
                                 alt="Foto Depan" 
                                 class="w-full h-full object-cover transition transform group-hover:scale-105 duration-500">
                            
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-300"></div>
                        </div>
                        <a href="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_depan) }}" target="_blank" class="text-blue-600 text-xs hover:underline mt-1 inline-block">
                            Lihat Ukuran Penuh
                        </a>
                    @else
                        <div class="aspect-video w-full bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="text-sm">Tidak ada foto depan</span>
                        </div>
                    @endif
                </div>

                <div class="space-y-2">
                    <p class="text-xs font-bold text-slate-500 uppercase">Bagian Dalam / Ruang Tamu</p>
                    @if($kk->profilEkonomi->foto_rumah_dalam)
                        <div class="aspect-video w-full rounded-xl overflow-hidden border border-slate-200 shadow-sm relative group">
                            <img src="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_dalam) }}" 
                                 alt="Foto Dalam" 
                                 class="w-full h-full object-cover transition transform group-hover:scale-105 duration-500">
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition duration-300"></div>
                        </div>
                        <a href="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_dalam) }}" target="_blank" class="text-blue-600 text-xs hover:underline mt-1 inline-block">
                            Lihat Ukuran Penuh
                        </a>
                    @else
                        <div class="aspect-video w-full bg-slate-50 rounded-xl border-2 border-dashed border-slate-200 flex flex-col items-center justify-center text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mb-2 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span class="text-sm">Tidak ada foto dalam</span>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div class="p-6 bg-yellow-50 border border-yellow-100 rounded-xl text-center text-yellow-700">
                <p class="font-bold">Data Survei Profil Ekonomi Belum Tersedia</p>
                <p class="text-sm">Foto rumah belum diupload oleh operator.</p>
            </div>
        @endif
    </div>
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-bold text-slate-700">Daftar Anggota Keluarga & Status Bantuan</h3>
        </div>
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">NIK / Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Hubungan</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Pekerjaan</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Riwayat Bantuan Sosial</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($kk->anggota as $anggota)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $anggota->nama_lengkap }}</div>
                        <div class="text-xs text-slate-500 font-mono">{{ $anggota->nik }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $anggota->status_hubungan }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $anggota->pekerjaan }}</td>
                    <td class="px-6 py-4">
                        @if($anggota->riwayatBansos->count() > 0)
                            <div class="flex flex-wrap gap-2">
                                @foreach($anggota->riwayatBansos as $bansos)
                                    @if($bansos->status_aktif == 'aktif')
                                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs font-bold border border-blue-200" title="Tahun: {{ $bansos->tahun_anggaran }}">
                                            {{ $bansos->jenis_bantuan }} (Aktif)
                                        </span>
                                    @else
                                        <span class="bg-slate-100 text-slate-500 px-2 py-1 rounded text-xs border border-slate-200">
                                            {{ $bansos->jenis_bantuan }} (Non-Aktif)
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @else
                            <span class="text-slate-400 text-xs italic">- Tidak menerima bantuan -</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection