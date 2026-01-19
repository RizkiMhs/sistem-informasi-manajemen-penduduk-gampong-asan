@extends('layouts.admin')

@section('title', 'Manajemen User')
@section('page_title', 'Kelola Pengguna Sistem')

@section('content')

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-xl shadow-sm transition flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-xl mb-6">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-xl mb-6">{{ session('error') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Nama Lengkap</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Username</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Role / Jabatan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase">Terdaftar</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach($users as $user)
                <tr class="hover:bg-slate-50">
                    <td class="px-6 py-4 font-bold text-slate-800">{{ $user->nama_lengkap }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $user->username }}</td>
                    <td class="px-6 py-4">
                        @if($user->role == 'admin')
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-xs font-bold">ADMIN / OPERATOR</span>
                        @else
                            <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded text-xs font-bold">GEUCHIK / PIMPINAN</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-slate-500">{{ $user->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-right">
                        @if(Auth::id() != $user->id_user)
                            <form action="{{ route('admin.users.destroy', $user->id_user) }}" method="POST" onsubmit="return confirm('Hapus user ini? Dia tidak akan bisa login lagi.');">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 font-bold text-sm">Hapus</button>
                            </form>
                        @else
                            <span class="text-slate-300 italic text-xs">Akun Sendiri</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">{{ $users->links() }}</div>
    </div>
@endsection