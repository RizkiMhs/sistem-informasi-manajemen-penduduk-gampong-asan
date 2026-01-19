@extends('layouts.admin')
@section('title', 'Data Profil Ekonomi')
@section('page_title', 'Rekapitulasi Sosial Ekonomi')

@section('content')
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Kepala Keluarga</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Skor</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Rekomendasi</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status Validasi</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($profil as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-800">{{ $p->kartuKeluarga->nama_kepala_keluarga }}</div>
                        <div class="text-xs text-slate-500">No KK: {{ $p->no_kk }}</div>
                    </td>
                    <td class="px-6 py-4 font-bold">{{ $p->skor_kemiskinan }}</td>
                    <td class="px-6 py-4">
                        @if($p->rekomendasi_sistem == 'layak')
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">LAYAK BANTU</span>
                        @else
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">MAMPU</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($p->validasi_geuchik == 'pending')
                            <span class="text-orange-500 text-xs font-bold">Menunggu</span>
                        @elseif($p->validasi_geuchik == 'disetujui')
                            <span class="text-green-600 text-xs font-bold">Disetujui</span>
                        @else
                            <span class="text-red-600 text-xs font-bold">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.kk.show', $p->no_kk) }}" class="text-blue-600 hover:underline text-sm font-bold">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $profil->links() }}</div>
    </div>
@endsection