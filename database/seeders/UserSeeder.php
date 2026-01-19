<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Akun Admin (Operator Gampong)
        User::create([
            'nama_lengkap' => 'Operator Gampong',
            'username' => 'admin',
            'password' => Hash::make('admin123'), // Password hash
            'role' => 'admin',
        ]);

        // Buat Akun Geuchik (Pimpinan)
        User::create([
            'nama_lengkap' => 'Pak Geuchik',
            'username' => 'geuchik',
            'password' => Hash::make('geuchik123'),
            'role' => 'geuchik',
        ]);
    }
}