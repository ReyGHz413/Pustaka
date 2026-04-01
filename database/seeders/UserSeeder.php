<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun Administrator sesuai struktur tabel pustaka
        User::create([
            'username'    => 'admin_perpus',
            'password'    => Hash::make('admin123'), // Ganti dengan password yang aman
            'email'       => 'admin@pustaka.com',
            'namaLengkap' => 'Administrator Utama',
            'alamat'      => 'Jl. Perpustakaan No. 1, Kota Digital',
            'role'        => 'administrator', // Role sesuai enum
        ]);

        // Opsional: Membuat akun Petugas untuk testing [cite: 53, 59]
        User::create([
            'username'    => 'petugas_satu',
            'password'    => Hash::make('petugas123'),
            'email'       => 'petugas@pustaka.com',
            'namaLengkap' => 'Petugas Perpustakaan',
            'alamat'      => 'Area Pelayanan Perpus',
            'role'        => 'petugas', 
        ]);
    }
}