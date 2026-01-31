<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class RolesAndAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        // 1️⃣ Create roles
        $roles = ['admin', 'site_engineer', 'plant_officer'];
        foreach ($roles as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        // 2️⃣ Create default admin user
        $adminEmail = 'admin@example.com'; // change to your preferred email
        $adminPassword = 'password123';    // change to a secure password

        $admin = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name'     => 'Super Admin',
                'password' => Hash::make($adminPassword)
            ]
        );

        // 3️⃣ Assign admin role to the user
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $this->command->info('Seeder completed: Roles created and admin user assigned.');
    }
}
