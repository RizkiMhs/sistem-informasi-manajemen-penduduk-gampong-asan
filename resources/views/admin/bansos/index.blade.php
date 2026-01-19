@extends('layouts.admin')

@section('title', 'Data Bantuan Sosial')
@section('page_title', 'Rekapitulasi Bantuan Sosial')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.bansos.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl shadow-sm transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Input Penerima Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Penerima (NIK/Nama)</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Jenis Bantuan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Tahun</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Status</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse($bansos as $b)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-bold text-slate-800">{{ $b->penduduk->nama_lengkap }}</div>
                        <div class="text-xs text-slate-500">{{ $b->nik }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">{{ $b->jenis_bantuan }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $b->tahun_anggaran }}</td>
                    <td class="px-6 py-4">
                        @if($b->status_aktif == 'aktif')
                            <span class="text-green-600 font-bold text-xs flex items-center gap-1">
                                <span class="h-2 w-2 bg-green-500 rounded-full"></span> Aktif
                            </span>
                        @else
                            <span class="text-slate-400 font-bold text-xs">Non-Aktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('admin.bansos.destroy', $b->id_bansos) }}" method="POST" onsubmit="return confirm('Hapus data ini?');">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-700 font-bold text-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-400">Belum ada data penerima bantuan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4">{{ $bansos->links() }}</div>
    </div>

@endsection