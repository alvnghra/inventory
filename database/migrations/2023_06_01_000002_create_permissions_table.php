<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('module'); // Group permissions by module
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Create role_permission pivot table
        Schema::create('role_permission', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained()->onDelete('cascade');
            $table->foreignId('permission_id')->constrained()->onDelete('cascade');
            $table->primary(['role_id', 'permission_id']);
            $table->timestamps();
        });

        // Insert basic permissions
        $permissions = $this->getBasicPermissions();
        DB::table('permissions')->insert($permissions);

        // Assign all permissions to superadmin
        $superadminRole = DB::table('roles')->where('name', 'superadmin')->first();
        $allPermissions = DB::table('permissions')->get();

        $rolePermissions = [];
        foreach ($allPermissions as $permission) {
            $rolePermissions[] = [
                'role_id' => $superadminRole->id,
                'permission_id' => $permission->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('role_permission')->insert($rolePermissions);
    }

    /**
     * Define basic permissions
     */
    private function getBasicPermissions(): array
    {
        $timestamp = now();
        return [
            // User management
            [
                'name' => 'users.view',
                'display_name' => 'View Users',
                'module' => 'users',
                'description' => 'Can view user list and details',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'users.create',
                'display_name' => 'Create Users',
                'module' => 'users',
                'description' => 'Can create new users',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'users.edit',
                'display_name' => 'Edit Users',
                'module' => 'users',
                'description' => 'Can edit existing users',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'users.delete',
                'display_name' => 'Delete Users',
                'module' => 'users',
                'description' => 'Can delete users',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Item management
            [
                'name' => 'items.view',
                'display_name' => 'View Items',
                'module' => 'inventory',
                'description' => 'Can view item list and details',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'items.create',
                'display_name' => 'Create Items',
                'module' => 'inventory',
                'description' => 'Can create new items',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'items.edit',
                'display_name' => 'Edit Items',
                'module' => 'inventory',
                'description' => 'Can edit existing items',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'items.delete',
                'display_name' => 'Delete Items',
                'module' => 'inventory',
                'description' => 'Can delete items',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Location management
            [
                'name' => 'locations.view',
                'display_name' => 'View Locations',
                'module' => 'inventory',
                'description' => 'Can view location list and details',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'locations.create',
                'display_name' => 'Create Locations',
                'module' => 'inventory',
                'description' => 'Can create new locations',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'locations.edit',
                'display_name' => 'Edit Locations',
                'module' => 'inventory',
                'description' => 'Can edit existing locations',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'locations.delete',
                'display_name' => 'Delete Locations',
                'module' => 'inventory',
                'description' => 'Can delete locations',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Transaction management
            [
                'name' => 'transactions.view',
                'display_name' => 'View Transactions',
                'module' => 'transactions',
                'description' => 'Can view transaction list and details',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'transactions.create',
                'display_name' => 'Create Transactions',
                'module' => 'transactions',
                'description' => 'Can create new transactions',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'transactions.approve',
                'display_name' => 'Approve Transactions',
                'module' => 'transactions',
                'description' => 'Can approve or reject transactions',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'transactions.delete',
                'display_name' => 'Delete Transactions',
                'module' => 'transactions',
                'description' => 'Can delete transactions',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            
            // Reports
            [
                'name' => 'reports.view',
                'display_name' => 'View Reports',
                'module' => 'reports',
                'description' => 'Can view all reports',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
            [
                'name' => 'reports.export',
                'display_name' => 'Export Reports',
                'module' => 'reports',
                'description' => 'Can export reports',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ],
        ];
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permission');
        Schema::dropIfExists('permissions');
    }
}; 