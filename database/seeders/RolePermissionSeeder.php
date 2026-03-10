<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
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
            'view_patients',
            'create_patients',
            'edit_patients',
            'delete_patients',

            // Appointment Management
            'view_appointments',
            'create_appointments',
            'edit_appointments',

            // Medical Records
            'view_medical_records',
            'create_medical_records',
            'edit_medical_records',

            // Prescriptions
            'view_prescriptions',
            'create_prescriptions',
            'edit_prescriptions',

            // Medicines
            'view_medicines',
            'create_medicines',
            'edit_medicines',
            'delete_medicines',

            // Transactions
            'view_transactions',
            'create_transactions',
            'edit_transactions',

            // Finance Reports
            'view_finance_reports',
            'view_expenditures',
            'create_expenditures',

            // Payroll
            'view_salaries',
            'create_salaries',
            'view_attendances',
            'edit_attendances',

            // User & Role Management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',
            'manage_roles',

            // Audit
            'view_activity_logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $dokterRole = Role::firstOrCreate(['name' => 'dokter']);
        $kasirRole = Role::firstOrCreate(['name' => 'kasir']);
        $perawatRole = Role::firstOrCreate(['name' => 'perawat']);

        // Assign permissions to Admin (All permissions)
        $adminRole->syncPermissions(Permission::all());

        // Assign permissions to Dokter
        $dokterRole->syncPermissions([
            'view_patients',
            'view_appointments',
            'view_medical_records',
            'create_medical_records',
            'edit_medical_records',
            'view_prescriptions',
            'create_prescriptions',
            'edit_prescriptions',
            'view_medicines',
        ]);

        // Assign permissions to Kasir
        $kasirRole->syncPermissions([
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
        ]);

        // Assign permissions to Perawat
        $perawatRole->syncPermissions([
            'view_patients',
            'view_appointments',
        ]);

        echo "✅ Roles and permissions created successfully!\n";
    }
}
