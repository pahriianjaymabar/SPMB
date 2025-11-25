<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jurusan;
use App\Models\Gelombang;
use App\Models\Wilayah;
use App\Models\Pengguna;
use App\Models\User;

class PPDBSeeder extends Seeder
{
    public function run()
    {
        // Seed Jurusan
        Jurusan::create(['kode' => 'PPLG', 'nama' => 'Pengembangan Perangkat Lunak dan Gim', 'kuota' => 36]);
        Jurusan::create(['kode' => 'AKL', 'nama' => 'Akuntansi dan Keuangan Lembaga', 'kuota' => 36]);
        Jurusan::create(['kode' => 'DKV', 'nama' => 'Desain Komunikasi Visual', 'kuota' => 36]);
        Jurusan::create(['kode' => 'ANM', 'nama' => 'Animasi', 'kuota' => 36]);
        Jurusan::create(['kode' => 'BDP', 'nama' => 'Bisnis Daring dan Pemasaran', 'kuota' => 36]);

        // Seed Gelombang
        Gelombang::create([
            'nama' => 'Gelombang 1',
            'tahun' => 2026,
            'tgl_mulai' => '2026-01-01',
            'tgl_selesai' => '2026-03-31',
            'biaya_daftar' => 250000
        ]);
        
        Gelombang::create([
            'nama' => 'Gelombang 2',
            'tahun' => 2026,
            'tgl_mulai' => '2026-04-01',
            'tgl_selesai' => '2026-06-30',
            'biaya_daftar' => 300000
        ]);

        // Seed Wilayah
        Wilayah::create([
            'provinsi' => 'Jawa Barat',
            'kabupaten' => 'Bandung',
            'kecamatan' => 'Bandung Wetan',
            'kelurahan' => 'Cihapit',
            'kodepos' => '40114'
        ]);
        
        Wilayah::create([
            'provinsi' => 'Jawa Barat',
            'kabupaten' => 'Bandung',
            'kecamatan' => 'Coblong',
            'kelurahan' => 'Lebak Gede',
            'kodepos' => '40132'
        ]);
        
        Wilayah::create([
            'provinsi' => 'Jawa Barat',
            'kabupaten' => 'Bandung',
            'kecamatan' => 'Sukasari',
            'kelurahan' => 'Geger Kalong',
            'kodepos' => '40153'
        ]);

        // Seed Pengguna
        Pengguna::create([
            'nama' => 'Admin PPDB',
            'email' => 'admin@ppdb.sch.id',
            'password_hash' => bcrypt('password'),
            'role' => 'admin',
            'aktif' => 1
        ]);

        Pengguna::create([
            'nama' => 'Verifikator',
            'email' => 'verifikator@ppdb.sch.id',
            'password_hash' => bcrypt('password'),
            'role' => 'verifikator_adm',
            'aktif' => 1
        ]);

        // Seed Users untuk login
        User::create([
            'name' => 'Admin PPDB',
            'email' => 'admin@baknus.sch.id',
            'password' => 'password',
            'role' => 'admin_panitia',
            'is_active' => true
        ]);

        User::create([
            'name' => 'Verifikator',
            'email' => 'verifikator@baknus.sch.id',
            'password' => 'password',
            'role' => 'verifikator',
            'is_active' => true
        ]);
    }
}