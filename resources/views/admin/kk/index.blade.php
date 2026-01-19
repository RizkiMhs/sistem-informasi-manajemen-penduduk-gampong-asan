@extends('layouts.admin')

@section('title', 'Data Kartu Keluarga')
@section('page_title', 'Master Data Kartu Keluarga')

@section('content')

    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
        
        <div class="flex gap-2">
            <a href="{{ route('admin.kk.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl shadow-sm transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Manual
            </a>

            <button onclick="document.getElementById('importModal').classList.remove('hidden')" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded-xl shadow-sm transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Import Excel
            </button>
        </div>

        <form action="{{ route('admin.kk.index') }}" method="GET" class="w-full md:w-1/3">
            <div class="relative">
                <input type="text" name="search" value="{{ request('search') }}" class="w-full pl-10 pr-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cari No KK / Nama Kepala...">
                <div class="absolute left-3 top-2.5 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </form>
    </div>

    @if(session('import_errors'))
        <div class="relative bg-red-50 border border-red-200 text-red-700 px-4 py-4 rounded-xl mb-6" role="alert">
            <div class="flex items-center gap-2 mb-2 pr-8"> <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <strong class="font-bold text-lg">Peringatan Import!</strong>
            </div>
            
            <p class="mb-2 text-sm">Sebagian data berhasil masuk, namun data berikut <b>GAGAL</b> disimpan:</p>
            
            <ul class="list-disc list-inside text-sm space-y-1 ml-2 bg-white p-3 rounded border border-red-100 max-h-40 overflow-y-auto">
                @foreach(session('import_errors') as $error)
                    <li class="text-red-600">{{ $error }}</li>
                @endforeach
            </ul>

            <button onclick="this.parentElement.remove()" class="absolute top-4 right-4 text-red-400 hover:text-red-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    @if(session('success'))
        <div class="relative bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6" role="alert">
            <div class="pr-8">
                <strong class="font-bold">Berhasil!</strong> {{ session('success') }}
            </div>
            
            <button onclick="this.parentElement.remove()" class="absolute top-3 right-4 text-green-500 hover:text-green-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif
    
    @if(session('warning'))
        <div class="relative bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-3 rounded-xl mb-6" role="alert">
            <div class="pr-8">
                {{ session('warning') }}
            </div>

            <button onclick="this.parentElement.remove()" class="absolute top-3 right-4 text-yellow-500 hover:text-yellow-700 transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">No. KK</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Kepala Keluarga</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Alamat</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">RT/RW</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-slate-200">
                @forelse($kartuKeluarga as $kk)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-6 py-4 text-sm font-medium text-slate-900">{{ $kk->no_kk }}</td>
                    <td class="px-6 py-4 text-sm text-slate-700 font-bold uppercase">{{ $kk->nama_kepala_keluarga }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $kk->alamat_dusun }}</td>
                    <td class="px-6 py-4 text-sm text-slate-600">{{ $kk->rt_rw }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <a href="{{ route('admin.kk.show', $kk->no_kk) }}" class="text-blue-600 hover:text-blue-900 mr-2 font-bold">Detail</a>
                        
                        <a href="{{ route('admin.kk.edit', $kk->no_kk) }}" class="text-yellow-600 hover:text-yellow-900 mr-2 font-bold">Edit</a>
                        
                        <form action="{{ route('admin.kk.destroy', $kk->no_kk) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-400">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="px-6 py-4 border-t border-slate-200">
            {{ $kartuKeluarga->appends(['search' => request('search')])->links() }}
        </div>
    </div>

    <div id="importModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex justify-center items-center">
        <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-2xl">
            <div class="flex justify-between items-center mb-4 border-b pb-2">
                <h3 class="text-lg font-bold text-slate-800">Import Data Excel</h3>
                <button onclick="document.getElementById('importModal').classList.add('hidden')" class="text-slate-400 hover:text-red-500">&times;</button>
            </div>
            
            <form action="{{ route('admin.kk.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Pilih File (.xlsx / .csv)</label>
                    <input type="file" name="file" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                    <p class="text-xs text-slate-400 mt-2">Pastikan header kolom: <b>no_kk, nama_kepala_keluarga, alamat_dusun, rt_rw, nik, nama_lengkap, jenis_kelamin, tgl_lahir, nama_ibu_kandung, pekerjaan, status_hubungan</b></p>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('importModal').classList.add('hidden')" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-bold">Upload</button>
                </div>
            </form>
        </div>
    </div>

@endsection