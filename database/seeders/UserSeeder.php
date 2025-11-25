<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Panitia',
            'email' => 'admin@baknus.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin_panitia',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Calon Siswa',
            'email' => 'siswa@gmail.com',
            'password' => Hash::make('siswa123'),
            'role' => 'pendaftar',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@baknus.sch.id',
            'password' => Hash::make('verif123'),
            'role' => 'verifikator',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Bagian Keuangan',
            'email' => 'keuangan@baknus.sch.id',
            'password' => Hash::make('keuangan123'),
            'role' => 'bagian_keuangan',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Kepala Sekolah',
            'email' => 'kepsek@baknus.sch.id',
            'password' => Hash::make('kepsek123'),
            'role' => 'kepala_sekolah',
            'is_active' => true,
        ]);
    }
}