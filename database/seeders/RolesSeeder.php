<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\User;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $roles = [
            [
                'name' => 'superadmin',
                'display_name' => 'Super Administrator',
                'description' => 'Full system access with all privileges',
                'is_system' => true,
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Manages the system with limited super admin access',
                'is_system' => true,
            ],
            [
                'name' => 'staff',
                'display_name' => 'Staff',
                'description' => 'Regular staff member with basic access',
                'is_system' => true,
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                $role
            );
        }
        
        // Get the superadmin role ID
        $superadminRole = Role::where('name', 'superadmin')->first();
        
        if ($superadminRole) {
            // Create a superadmin user if it doesn't exist
            User::updateOrCreate(
                ['username' => 'superadmin'],
                [
                    'username' => 'superadmin',
                    'email' => 'superadmin@example.com',
                    'full_name' => 'Super Admin',
                    'role_id' => $superadminRole->id,
                    'is_active' => true,
                    'password' => Hash::make('superadmin123'), // Default password, change in production!
                ]
            );
            
            // Create a test admin user
            $adminRole = Role::where('name', 'admin')->first();
            if ($adminRole) {
                User::updateOrCreate(
                    ['username' => 'admin'],
                    [
                        'username' => 'admin',
                        'email' => 'admin@example.com',
                        'full_name' => 'Admin User',
                        'role_id' => $adminRole->id,
                        'is_active' => true,
                        'password' => Hash::make('admin123'), // Default password, change in production!
                    ]
                );
            }
        }
    }
} 