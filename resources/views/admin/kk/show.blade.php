@extends('layouts.admin')

@section('title', 'Detail Kartu Keluarga')
@section('page_title', 'Detail Keluarga')

@section('content')

    <div class="max-w-5xl mx-auto">
        <a href="{{ route('admin.kk.index') }}" class="text-slate-500 hover:text-blue-600 text-sm mb-4 inline-block flex items-center gap-1">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Kembali ke Daftar KK
        </a>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
            <div class="flex justify-between items-start border-b border-slate-100 pb-4 mb-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-800">{{ $kk->no_kk }}</h2>
                    <p class="text-slate-500 text-sm">Nomor Kartu Keluarga</p>
                </div>
                <div class="text-right">
                    <h3 class="text-lg font-bold text-slate-700">{{ $kk->nama_kepala_keluarga }}</h3>
                    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-1 rounded">Kepala Keluarga</span>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                <div>
                    <span class="block text-slate-400">Alamat / Dusun</span>
                    <span class="font-semibold text-slate-700">{{ $kk->alamat_dusun }}</span>
                </div>
                <div>
                    <span class="block text-slate-400">RT / RW</span>
                    <span class="font-semibold text-slate-700">{{ $kk->rt_rw }}</span>
                </div>
                <div>
                    <span class="block text-slate-400">Terdaftar Sejak</span>
                    <span class="font-semibold text-slate-700">{{ \Carbon\Carbon::parse($kk->tgl_input)->format('d M Y') }}</span>
                </div>
                <div>
                    <span class="block text-slate-400">Jumlah Anggota</span>
                    <span class="font-semibold text-slate-700">{{ $kk->anggota->count() }} Jiwa</span>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 mb-6">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-slate-800 text-lg">Profil Ekonomi & Sosial</h3>
                    <p class="text-slate-500 text-sm">Status survey DTSEN untuk keluarga ini.</p>
                    {{-- Pendapatan Bulanan --}}
                    <div class="mt-4">
                        <span class="block text-xs text-slate-400">Estimasi Pendapatan Bulanan</span>
                        @if($kk->profilEkonomi)
                            <span class="text-xl font-bold text-slate-700">
                                Rp {{ number_format($kk->profilEkonomi->jumlah_pendapatan_bulanan, 0, ',', '.') }}
                            </span>
                        @else
                            <span class="text-sm text-slate-400 italic">Belum diinput</span>
                        @endif
                    </div>
                </div>
                

                @if($kk->profilEkonomi)
                    <div class="text-right">
                        <span class="block text-xs text-slate-400 uppercase font-bold">Skor Kemiskinan</span>
                        <span class="text-2xl font-bold {{ $kk->profilEkonomi->skor_kemiskinan >= 10 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $kk->profilEkonomi->skor_kemiskinan }} Poin
                        </span>
                        <div class="mt-1">
                            @if($kk->profilEkonomi->rekomendasi_sistem == 'layak')
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-bold">REKOMENDASI: LAYAK DIBANTU</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">MAMPU / TIDAK LAYAK</span>
                            @endif
                        </div>
                        
                    </div>
                @else
                    <a href="{{ route('admin.profil.create', $kk->no_kk) }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded-xl shadow-md transition">
                        + Input Data Survey
                    </a>
                @endif
            </div>

            @if($kk->profilEkonomi)
                <div class="grid grid-cols-2 gap-4 mt-6 border-t border-slate-100 pt-4">

                    <div>
                        <span class="text-xs text-slate-400 block mb-2">Foto Rumah Depan</span>
                        <img src="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_depan) }}" class="w-full h-48 object-cover rounded-lg border border-slate-200">
                    </div>
                    @if($kk->profilEkonomi->foto_rumah_dalam)
                    <div>
                        <span class="text-xs text-slate-400 block mb-2">Foto Rumah Dalam</span>
                        <img src="{{ asset('storage/' . $kk->profilEkonomi->foto_rumah_dalam) }}" class="w-full h-48 object-cover rounded-lg border border-slate-200">
                    </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-6 border-b border-slate-100 flex justify-between items-center bg-slate-50">
                <h3 class="font-bold text-slate-800">Daftar Anggota Keluarga</h3>
                
                <a href="{{ route('admin.penduduk.create', ['no_kk' => $kk->no_kk]) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold py-2 px-4 rounded-xl transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Anggota
                </a>
            </div>

            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">NIK</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Nama Lengkap</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">L/P</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Tgl Lahir</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                    </tr>
                </thead>
<tbody class="divide-y divide-slate-200">
                    @forelse($kk->anggota as $warga)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $warga->nik }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700 font-bold">{{ $warga->nama_lengkap }}</td>
                        <td class="px-6 py-4 text-sm text-slate-700">
                            @if($warga->jenis_kelamin == 'L')
                                <span class="text-blue-600 font-bold bg-blue-50 px-2 py-0.5 rounded">L</span>
                            @else
                                <span class="text-pink-600 font-bold bg-pink-50 px-2 py-0.5 rounded">P</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $warga->tgl_lahir }}</td>
                        <td class="px-6 py-4 text-sm">
                            <span class="px-2 py-1 text-xs font-bold rounded {{ $warga->status_mutasi == 'hidup' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ strtoupper($warga->status_mutasi) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-sm">
                            
                            <a href="{{ route('admin.penduduk.edit', $warga->nik) }}" class="text-yellow-600 hover:text-yellow-800 font-bold mr-3 inline-flex items-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                </svg>
                                Edit
                            </a>

                            <form action="{{ route('admin.penduduk.destroy', $warga->nik) }}" method="POST" onsubmit="return confirm('Hapus warga ini?');" class="inline">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold inline-flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Hapus
                                </button>
                            </form>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-slate-400 italic bg-slate-50 border border-dashed border-slate-200 m-4 rounded-lg">
                            <p class="mb-2">Belum ada anggota keluarga.</p> 
                            <p class="text-xs">Klik tombol "Tambah Anggota" di atas untuk memulai.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection