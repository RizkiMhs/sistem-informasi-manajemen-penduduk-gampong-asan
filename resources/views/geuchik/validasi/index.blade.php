@extends('layouts.geuchik')

@section('title', 'Validasi Usulan')
@section('page_title', 'Validasi Data Kemiskinan')

@section('content')

    @if(session('success'))
        <div class="bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-6 border-b border-slate-100 bg-slate-50">
            <h3 class="font-bold text-slate-800">Daftar Antrian Validasi</h3>
            <p class="text-sm text-slate-500">Silakan tinjau data berikut sebelum disahkan.</p>
        </div>

        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-white">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kepala Keluarga</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kondisi Rumah</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Skor & Rekomendasi</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Foto</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Keputusan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($usulan as $item)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800">{{ $item->kartuKeluarga->nama_kepala_keluarga }}</div>
                        <div class="text-xs text-slate-500">NO KK: {{ $item->no_kk }}</div>
                        <div class="text-xs text-slate-500">{{ $item->kartuKeluarga->alamat_dusun }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">
                        <ul class="list-disc list-inside text-xs">
                            <li>Lantai: <b>{{ ucfirst($item->jenis_lantai) }}</b></li>
                            <li>Dinding: <b>{{ ucfirst($item->jenis_dinding) }}</b></li>
                            <li>Kendaraan: <b>{{ str_replace('_', ' ', ucfirst($item->aset_kendaraan)) }}</b></li>
                        </ul>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-lg font-bold {{ $item->skor_kemiskinan >= 10 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $item->skor_kemiskinan }} Poin
                        </div>
                        @if($item->rekomendasi_sistem == 'layak')
                            <span class="inline-block bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold mt-1">Layak Dibantu</span>
                        @else
                            <span class="inline-block bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold mt-1">Mampu</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ asset('storage/' . $item->foto_rumah_depan) }}" target="_blank">
                            <img src="{{ asset('storage/' . $item->foto_rumah_depan) }}" class="h-16 w-24 object-cover rounded-lg border border-slate-200 hover:scale-150 transition transform origin-left">
                        </a>
                        <span class="text-[10px] text-blue-500 block mt-1">*Klik untuk perbesar</span>
                    </td>
                    <td class="px-6 py-4 text-right space-y-2">
                        <form action="{{ route('geuchik.validasi.approve', $item->id_profil) }}" method="POST">
                            @csrf
                            <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2 px-4 rounded-lg shadow-sm transition flex items-center justify-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                SETUJUI
                            </button>
                        </form>
                        
                        <form action="{{ route('geuchik.validasi.reject', $item->id_profil) }}" method="POST" onsubmit="return confirm('Yakin ingin menolak usulan ini?');">
                            @csrf
                            <button class="w-full bg-white border border-red-200 text-red-600 hover:bg-red-50 text-xs font-bold py-2 px-4 rounded-lg transition flex items-center justify-center gap-1">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                TOLAK
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-3 opacity-50" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <p>Tidak ada data pending.</p>
                        <p class="text-sm">Semua usulan sudah divalidasi!</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="px-6 py-4">
            {{ $usulan->links() }}
        </div>
    </div>

@endsection