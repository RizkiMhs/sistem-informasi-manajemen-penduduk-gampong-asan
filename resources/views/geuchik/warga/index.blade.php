@extends('layouts.geuchik')

@section('title', 'Data Kepala Keluarga')
@section('page_title', 'Monitoring Data Keluarga')

@section('content')

    <div class="mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm w-full md:w-auto">
            <h3 class="font-bold text-slate-700">Total Keluarga (KK)</h3>
            <p class="text-xs text-slate-500">{{ \App\Models\TbKartuKeluarga::count() }} Kepala Keluarga Terdaftar</p>
        </div>

        <form action="{{ route('geuchik.warga.index') }}" method="GET" class="flex gap-2 w-full md:w-auto">
            <input type="text" name="search" class="w-full px-4 py-2 border rounded-lg text-sm focus:ring-emerald-500 focus:border-emerald-500" placeholder="Cari No KK / Nama Kepala..." value="{{ request('search') }}">
            <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-emerald-700">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kepala Keluarga</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Alamat</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Jml Anggota</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status Sosial (DTSEN)</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($keluarga as $k)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-900">{{ $k->nama_kepala_keluarga }}</div>
                        <div class="text-xs text-slate-500 font-mono">{{ $k->no_kk }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $k->alamat_dusun }} (RT {{ $k->rt_rw }})</td>
                    <td class="px-6 py-4 text-sm">
                        <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-bold">
                            {{ $k->anggota->count() }} Jiwa
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($k->profilEkonomi)
                            @if($k->profilEkonomi->rekomendasi_sistem == 'layak')
                                <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold border border-red-200">LAYAK DIBANTU</span>
                            @else
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold border border-green-200">MAMPU / SEJAHTERA</span>
                            @endif
                        @else
                            <span class="text-slate-400 text-xs italic">Belum disurvei</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('geuchik.warga.show', $k->no_kk) }}" class="text-emerald-600 hover:text-emerald-800 font-bold text-sm bg-emerald-50 px-3 py-1.5 rounded-lg hover:bg-emerald-100 transition">
                            Lihat Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $keluarga->links() }}</div>
    </div>

@endsection