<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // 1. Buat 3 Role (Abaikan jika sudah ada)
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        // 2. Buat Akun Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@polman.ac.id'], // Pengecekan agar tidak ganda
            [
                'name' => 'Bapak Super Admin',
                'password' => Hash::make('password123'),
            ]
        );
        $superAdmin->assignRole($superAdminRole);

        // 3. Buat Akun Admin Logistik
        $admin = User::firstOrCreate(
            ['email' => 'admin@polman.ac.id'],
            [
                'name' => 'Admin K3 & Logistik',
                'password' => Hash::make('password123'),
            ]
        );
        $admin->assignRole($adminRole);

        // 4. Buat Akun User (Mahasiswa)
        $mahasiswa = User::firstOrCreate(
            ['email' => 'mahasiswa@polman.ac.id'],
            [
                'name' => 'Budi Mahasiswa',
                'password' => Hash::make('password123'),
            ]
        );
        $mahasiswa->assignRole($userRole);
    }
}
