<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Calon Siswa permissions
            ['name' => 'register', 'display_name' => 'Mendaftar', 'description' => 'Dapat mendaftar sebagai calon siswa'],
            ['name' => 'upload_documents', 'display_name' => 'Upload Berkas', 'description' => 'Dapat melengkapi data & berkas'],
            ['name' => 'make_payment', 'display_name' => 'Pembayaran', 'description' => 'Dapat melakukan pembayaran'],
            ['name' => 'view_status', 'display_name' => 'Lihat Status', 'description' => 'Dapat memantau status pendaftaran'],
            
            // Admin Panitia permissions
            ['name' => 'manage_master_data', 'display_name' => 'Kelola Master Data', 'description' => 'Dapat mengelola master data'],
            ['name' => 'monitor_registration', 'display_name' => 'Pantau Pendaftar', 'description' => 'Dapat memantau pendaftar'],
            ['name' => 'create_reports', 'display_name' => 'Buat Laporan', 'description' => 'Dapat membuat laporan'],
            ['name' => 'manage_accounts', 'display_name' => 'Kelola Akun', 'description' => 'Dapat mengatur akun pengguna'],
            
            // Verifikator permissions
            ['name' => 'verify_documents', 'display_name' => 'Verifikasi Berkas', 'description' => 'Dapat memeriksa kelengkapan & kebenaran data/berkas'],
            
            // Keuangan permissions
            ['name' => 'create_invoice', 'display_name' => 'Buat Tagihan', 'description' => 'Dapat membuat/mengecek tagihan'],
            ['name' => 'verify_payment', 'display_name' => 'Verifikasi Pembayaran', 'description' => 'Dapat memverifikasi bukti pembayaran'],
            
            // Kepala Sekolah permissions
            ['name' => 'view_executive_dashboard', 'display_name' => 'Dashboard Eksekutif', 'description' => 'Dapat melihat dashboard eksekutif & ringkasan KPI'],
            
            // System permissions
            ['name' => 'send_notifications', 'display_name' => 'Kirim Notifikasi', 'description' => 'Sistem dapat mengirim notifikasi'],
            ['name' => 'audit_log', 'display_name' => 'Log Audit', 'description' => 'Sistem dapat mencatat audit log'],
            ['name' => 'auto_status_update', 'display_name' => 'Update Status Otomatis', 'description' => 'Sistem dapat memperbarui status otomatis'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles
        $roles = [
            [
                'name' => 'calon_siswa',
                'display_name' => 'Calon Siswa',
                'description' => 'Mendaftar, melengkapi data & berkas, melakukan pembayaran, memantau status.',
                'permissions' => ['register', 'upload_documents', 'make_payment', 'view_status']
            ],
            [
                'name' => 'admin_panitia',
                'display_name' => 'Admin Panitia',
                'description' => 'Mengelola master data, memantau pendaftar, membuat laporan, mengatur akun.',
                'permissions' => ['manage_master_data', 'monitor_registration', 'create_reports', 'manage_accounts']
            ],
            [
                'name' => 'verifikator',
                'display_name' => 'Verifikator Administrasi',
                'description' => 'Memeriksa kelengkapan & kebenaran data/berkas pendaftar.',
                'permissions' => ['verify_documents']
            ],
            [
                'name' => 'keuangan',
                'display_name' => 'Bagian Keuangan',
                'description' => 'Membuat/mengecek tagihan, memverifikasi bukti pembayaran.',
                'permissions' => ['create_invoice', 'verify_payment']
            ],
            [
                'name' => 'kepala_sekolah',
                'display_name' => 'Kepala Sekolah/Yayasan',
                'description' => 'Melihat dashboard eksekutif & ringkasan KPI.',
                'permissions' => ['view_executive_dashboard']
            ],
            [
                'name' => 'system',
                'display_name' => 'Sistem (Otomatis)',
                'description' => 'Mengirim notifikasi, mencatat audit log, pembaruan status otomatis.',
                'permissions' => ['send_notifications', 'audit_log', 'auto_status_update']
            ]
        ];

        foreach ($roles as $roleData) {
            $role = Role::create([
                'name' => $roleData['name'],
                'display_name' => $roleData['display_name'],
                'description' => $roleData['description']
            ]);

            // Attach permissions to role
            $permissions = Permission::whereIn('name', $roleData['permissions'])->get();
            $role->permissions()->attach($permissions);
        }
    }
}