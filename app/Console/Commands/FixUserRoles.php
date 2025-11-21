<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;

class FixUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:fix-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix user roles by ensuring all users have valid role_id values';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting user role fixes...');
        
        // Check if the users table has a role_id column
        if (!Schema::hasColumn('users', 'role_id')) {
            $this->error('The users table does not have a role_id column. Migration needed!');
            return 1;
        }
        
        // Check if roles table exists and has data
        $rolesCount = DB::table('roles')->count();
        if ($rolesCount === 0) {
            $this->warn('No roles found in the roles table. Running RolesSeeder...');
            $this->call('db:seed', ['--class' => 'RolesSeeder']);
        }
        
        // Get all role IDs and names
        $roles = DB::table('roles')->select('id', 'name')->get();
        $this->info('Available roles: ' . implode(', ', $roles->pluck('name')->toArray()));
        
        // Get roles by their names
        $superadminRole = $roles->where('name', 'superadmin')->first();
        $adminRole = $roles->where('name', 'admin')->first();
        $staffRole = $roles->where('name', 'staff')->first();
        
        if (!$superadminRole) {
            $this->error('Superadmin role not found in the database!');
            return 1;
        }
        
        // Check for users with missing or invalid role_id
        $this->info('Checking for users with missing or invalid role_id...');
        
        // Determine if we have a role column (old schema) or role_id (new schema)
        $hasRoleColumn = Schema::hasColumn('users', 'role');
        
        // Fix user roles
        $users = User::all();
        $fixed = 0;
        
        foreach ($users as $user) {
            $modified = false;
            
            // Check if user has old 'role' column and needs to be migrated to role_id
            if ($hasRoleColumn && empty($user->role_id)) {
                $oldRoleName = $user->role;
                $this->info("User {$user->username} has old role format: $oldRoleName");
                
                // Assign the appropriate role_id based on the old role name
                if ($oldRoleName === 'superadmin' && $superadminRole) {
                    $user->role_id = $superadminRole->id;
                    $modified = true;
                } elseif ($oldRoleName === 'admin' && $adminRole) {
                    $user->role_id = $adminRole->id;
                    $modified = true;
                } elseif ($oldRoleName === 'staff' && $staffRole) {
                    $user->role_id = $staffRole->id;
                    $modified = true;
                } else {
                    // Default to staff if no valid role
                    if ($staffRole) {
                        $user->role_id = $staffRole->id;
                        $modified = true;
                        $this->warn("User {$user->username} had invalid role: '$oldRoleName', defaulting to staff");
                    }
                }
            }
            
            // Check for missing role_id
            if (empty($user->role_id)) {
                // Default to staff role
                if ($staffRole) {
                    $user->role_id = $staffRole->id;
                    $modified = true;
                    $this->warn("User {$user->username} had no role_id, defaulting to staff");
                }
            }
            
            // Special case: Make sure 'superadmin' user has the superadmin role
            if ($user->username === 'superadmin' && $user->role_id !== $superadminRole->id) {
                $user->role_id = $superadminRole->id;
                $modified = true;
                $this->info("Fixed role for superadmin user");
            }
            
            // Save if modified
            if ($modified) {
                $user->save();
                $fixed++;
            }
        }
        
        // Make sure we have at least one superadmin user
        $superadminCount = User::whereHas('role', function ($query) {
            $query->where('name', 'superadmin');
        })->count();
        
        if ($superadminCount === 0) {
            $this->warn('No superadmin users found. Creating default superadmin...');
            
            User::create([
                'username' => 'superadmin',
                'email' => 'superadmin@example.com',
                'full_name' => 'Super Administrator',
                'role_id' => $superadminRole->id,
                'password' => bcrypt('superadmin123'),
                'is_active' => true,
            ]);
            
            $this->info('Created default superadmin user (username: superadmin, password: superadmin123)');
            $fixed++;
        }
        
        $this->info("Fixed $fixed user records");
        $this->info('User role fixes completed!');
        
        return 0;
    }
} 