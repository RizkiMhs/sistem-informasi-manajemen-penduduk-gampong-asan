@extends('layouts.admin')

@section('title', 'Data Seluruh Penduduk')
@section('page_title', 'Master Data Penduduk')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <form action="{{ route('admin.penduduk.index') }}" method="GET" class="w-full max-w-md flex gap-2">
            <input type="text" name="search" class="w-full px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cari Nama / NIK..." value="{{ request('search') }}">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-xl font-bold">Cari</button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">NIK / Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">JK</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">No. KK</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-slate-500 uppercase">Opsi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($penduduk as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-900">{{ $p->nama_lengkap }}</div>
                        <div class="text-xs text-slate-500">{{ $p->nik }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">{{ $p->jenis_kelamin }}</td>
                    <td class="px-6 py-4 text-sm text-blue-600 font-bold">
                        <a href="{{ route('admin.kk.show', $p->no_kk) }}" class="hover:underline">{{ $p->no_kk }}</a>
                    </td>
                    <td class="px-6 py-4">
                        @if($p->status_mutasi == 'hidup')
                            <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs font-bold">Hidup</span>
                        @else
                            <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-xs font-bold">{{ ucfirst($p->status_mutasi) }}</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.penduduk.edit', $p->nik) }}" class="text-yellow-600 hover:text-yellow-800 mr-3 font-bold text-sm">Edit</a>
                        
                        <form action="{{ route('admin.penduduk.destroy', $p->nik) }}" method="POST" onsubmit="return confirm('Hapus?')" class="inline">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 text-sm font-bold">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-6 text-center text-slate-400">Data tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">{{ $penduduk->links() }}</div>
    </div>
@endsection