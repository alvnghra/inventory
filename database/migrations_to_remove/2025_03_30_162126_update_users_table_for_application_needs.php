<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Rename name column to full_name if exists
            if (Schema::hasColumn('users', 'name')) {
                $table->renameColumn('name', 'full_name');
            } else if (!Schema::hasColumn('users', 'full_name')) {
                $table->string('full_name')->nullable();
            }
            
            // Add username column if not exists
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username')->unique()->after('id');
            }
            
            // Add role column if not exists
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('staff')->after('email');
            }
            
            // Add is_active column if not exists
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
            
            // Add last_login column if not exists
            if (!Schema::hasColumn('users', 'last_login')) {
                $table->timestamp('last_login')->nullable()->after('remember_token');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Reverse the changes (if needed)
            if (Schema::hasColumn('users', 'full_name')) {
                $table->renameColumn('full_name', 'name');
            }
            
            if (Schema::hasColumn('users', 'username')) {
                $table->dropColumn('username');
            }
            
            if (Schema::hasColumn('users', 'role')) {
                $table->dropColumn('role');
            }
            
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
            
            if (Schema::hasColumn('users', 'last_login')) {
                $table->dropColumn('last_login');
            }
        });
    }
};
