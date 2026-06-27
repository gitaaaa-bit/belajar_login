<?php

// File: database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // =============================================
        // Permission yang SUDAH ADA sebelumnya (dari seeder asli Anda)
        // =============================================
        Permission::firstOrCreate(['name' => 'view-dashboard']);
        Permission::firstOrCreate(['name' => 'view-users']);
        Permission::firstOrCreate(['name' => 'edit-users']);

        // =============================================
        // Permission BARU untuk Challenge 1 (Role Management)
        // Format dash, konsisten dengan permission yang sudah ada
        // =============================================
        Permission::firstOrCreate(['name' => 'view-roles']);
        Permission::firstOrCreate(['name' => 'create-roles']);
        Permission::firstOrCreate(['name' => 'edit-roles']);
        Permission::firstOrCreate(['name' => 'delete-roles']);

        // =============================================
        // Role: admin -> semua permission
        // =============================================
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // =============================================
        // Role: manager -> hanya dashboard (tidak berubah dari seeder asli)
        // =============================================
        $manager = Role::firstOrCreate(['name' => 'manager']);
        $manager->syncPermissions(['view-dashboard']);

        // =============================================
        // User Admin & Manager
        // Pakai firstOrCreate supaya tidak error kalau dijalankan ulang
        // atau user-nya sudah ada dari seeder sebelumnya
        // =============================================
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->syncRoles(['admin']);

        $managerUser = User::firstOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Manager User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $managerUser->syncRoles(['manager']);
    }
}