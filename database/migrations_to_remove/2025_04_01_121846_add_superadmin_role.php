<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First check if a default superadmin with username "superadmin" already exists
        $superadmin = User::where('username', 'superadmin')->first();
        
        if (!$superadmin) {
            // Create default superadmin user
            User::create([
                'username' => 'superadmin',
                'email' => 'superadmin@example.com', // Change this in production
                'full_name' => 'Super Administrator',
                'role' => User::ROLE_SUPERADMIN,
                'is_active' => true,
                'password' => Hash::make('superadmin123'), // Change this in production
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Do not remove superadmin on rollback, it's safer not to
        // If you want to remove, uncomment the following:
        // User::where('username', 'superadmin')->delete();
    }
};
