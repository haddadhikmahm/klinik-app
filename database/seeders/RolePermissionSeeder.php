<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeders.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Patient Management
            ['name' => 'view_patients', 'display_name' => 'Lihat Data Pasien'],
            ['name' => 'create_patients', 'display_name' => 'Tambah Pasien Baru'],
            ['name' => 'edit_patients', 'display_name' => 'Edit Data Pasien'],
            ['name' => 'delete_patients', 'display_name' => 'Hapus Data Pasien'],

            // Appointment Management
            ['name' => 'view_appointments', 'display_name' => 'Lihat Antrean'],
            ['name' => 'create_appointments', 'display_name' => 'Buat Antrean'],
            ['name' => 'edit_appointments', 'display_name' => 'Edit Antrean'],

            // Medical Records
            ['name' => 'view_medical_records', 'display_name' => 'Lihat Rekam Medis'],
            ['name' => 'create_medical_records', 'display_name' => 'Buat Rekam Medis'],
            ['name' => 'edit_medical_records', 'display_name' => 'Edit Rekam Medis'],

            // Prescriptions
            ['name' => 'view_prescriptions', 'display_name' => 'Lihat Resep'],
            ['name' => 'create_prescriptions', 'display_name' => 'Buat Resep'],
            ['name' => 'edit_prescriptions', 'display_name' => 'Edit Resep'],

            // Medicines
            ['name' => 'view_medicines', 'display_name' => 'Lihat Daftar Obat'],
            ['name' => 'create_medicines', 'display_name' => 'Tambah Obat'],
            ['name' => 'edit_medicines', 'display_name' => 'Edit Obat'],
            ['name' => 'delete_medicines', 'display_name' => 'Hapus Obat'],

            // Transactions
            ['name' => 'view_transactions', 'display_name' => 'Lihat Transaksi'],
            ['name' => 'create_transactions', 'display_name' => 'Buat Transaksi'],
            ['name' => 'edit_transactions', 'display_name' => 'Edit Transaksi'],

            // Finance Reports
            ['name' => 'view_finance_reports', 'display_name' => 'Lihat Laporan Keuangan'],
            ['name' => 'view_expenditures', 'display_name' => 'Lihat Pengeluaran'],
            ['name' => 'create_expenditures', 'display_name' => 'Tambah Pengeluaran'],

            // Payroll
            ['name' => 'view_salaries', 'display_name' => 'Lihat Data Gaji'],
            ['name' => 'create_salaries', 'display_name' => 'Buat Gaji Bulanan'],
            ['name' => 'view_attendances', 'display_name' => 'Lihat Absensi'],
            ['name' => 'edit_attendances', 'display_name' => 'Edit Absensi'],

            // User & Role Management
            ['name' => 'view_users', 'display_name' => 'Lihat Daftar Pengguna'],
            ['name' => 'create_users', 'display_name' => 'Tambah Pengguna'],
            ['name' => 'edit_users', 'display_name' => 'Edit Pengguna'],
            ['name' => 'delete_users', 'display_name' => 'Hapus Pengguna'],
            ['name' => 'manage_roles', 'display_name' => 'Kelola Role & Permission'],

            // Audit
            ['name' => 'view_activity_logs', 'display_name' => 'Lihat Activity Log'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles
        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full access to all features',
        ]);

        $dokterRole = Role::create([
            'name' => 'dokter',
            'display_name' => 'Dokter',
            'description' => 'Can view patients, create medical records, and prescribe medicines',
        ]);

        $kasirRole = Role::create([
            'name' => 'kasir',
            'display_name' => 'Kasir',
            'description' => 'Can manage appointments, transactions, and pharmacy',
        ]);

        $perawatRole = Role::create([
            'name' => 'perawat',
            'display_name' => 'Perawat',
            'description' => 'Can view appointments and assist with patient care',
        ]);

        // Assign permissions to Admin (All permissions)
        $adminPermissions = Permission::all()->pluck('id')->toArray();
        $adminRole->permissions()->attach($adminPermissions);

        // Assign permissions to Dokter
        $dokterPermissions = Permission::whereIn('name', [
            'view_patients',
            'view_appointments',
            'view_medical_records',
            'create_medical_records',
            'edit_medical_records',
            'view_prescriptions',
            'create_prescriptions',
            'edit_prescriptions',
            'view_medicines',
        ])->pluck('id')->toArray();
        $dokterRole->permissions()->attach($dokterPermissions);

        // Assign permissions to Kasir
        $kasirPermissions = Permission::whereIn('name', [
            'view_patients',
            'create_appointments',
            'view_appointments',
            'edit_appointments',
            'view_medicines',
            'edit_medicines',
            'view_transactions',
            'create_transactions',
            'edit_transactions',
            'view_prescriptions',
        ])->pluck('id')->toArray();
        $kasirRole->permissions()->attach($kasirPermissions);

        // Assign permissions to Perawat
        $perawatPermissions = Permission::whereIn('name', [
            'view_patients',
            'view_appointments',
        ])->pluck('id')->toArray();
        $perawatRole->permissions()->attach($perawatPermissions);

        echo "✅ Roles and permissions created successfully!\n";
    }
}
