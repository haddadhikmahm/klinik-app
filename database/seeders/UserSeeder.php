<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@klinik.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password123'),
                'role' => 'admin'
            ]
        );
        $admin->assignRole('admin');
        
        // Dokter
        $dokter = User::firstOrCreate(
            ['email' => 'dokter@klinik.com'],
            [
                'name' => 'Dr. Budi Santoso',
                'password' => Hash::make('password123'),
                'role' => 'dokter'
            ]
        );
        $dokter->assignRole('dokter');

        // Kasir
        $kasir = User::firstOrCreate(
            ['email' => 'kasir@klinik.com'],
            [
                'name' => 'Siti Kasir',
                'password' => Hash::make('password123'),
                'role' => 'kasir'
            ]
        );
        $kasir->assignRole('kasir');

        // Perawat
        $perawat = User::firstOrCreate(
            ['email' => 'perawat@klinik.com'],
            [
                'name' => 'Rina Perawat',
                'password' => Hash::make('password123'),
                'role' => 'perawat'
            ]
        );
        $perawat->assignRole('perawat');
    }
}
