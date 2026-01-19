@extends('layouts.admin')

@section('title', 'Tambah User')
@section('page_title', 'Registrasi Pengguna Baru')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full px-4 py-2 border rounded-xl" placeholder="Nama Operator / Pimpinan" required>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                <input type="text" name="username" class="w-full px-4 py-2 border rounded-xl" placeholder="Tanpa spasi, cth: admin2" required>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full px-4 py-2 border rounded-xl" placeholder="Minimal 6 karakter" required>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-700 mb-2">Role (Hak Akses)</label>
                <select name="role" class="w-full px-4 py-2 border rounded-xl bg-white" required>
                    <option value="admin">Admin (Operator Gampong)</option>
                    <option value="geuchik">Geuchik (Pimpinan)</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.users.index') }}" class="px-6 py-2 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 font-medium">Batal</a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold shadow-lg shadow-blue-200">Simpan User</button>
            </div>
        </form>
    </div>
</div>
@endsection