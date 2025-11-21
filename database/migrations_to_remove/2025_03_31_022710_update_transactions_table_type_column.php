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
        // We need to handle this carefully because MySQL has strict ENUM handling
        // First, check if ENUM values are 'IN' and 'OUT'
        Schema::table('transactions', function (Blueprint $table) {
            // Create a new column with the correct ENUM values
            $table->enum('new_type', ['depo', 'withdraw', 'transfer', 'adjustment'])->nullable()->after('type');
        });

        // Update the new column with the appropriate values
        DB::table('transactions')->whereNotNull('type')->update([
            'new_type' => DB::raw("CASE WHEN type = 'IN' THEN 'depo' WHEN type = 'OUT' THEN 'withdraw' ELSE NULL END")
        ]);

        // Drop the old column
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        // Rename the new column to the original name
        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('new_type', 'type');
        });

        // Make the column non-nullable
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('type', ['depo', 'withdraw', 'transfer', 'adjustment'])->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // We do the reverse process
        Schema::table('transactions', function (Blueprint $table) {
            // Create a new column with the old ENUM values
            $table->enum('old_type', ['IN', 'OUT'])->nullable()->after('type');
        });

        // Update the new column with the appropriate values
        DB::table('transactions')->whereNotNull('type')->update([
            'old_type' => DB::raw("CASE WHEN type = 'depo' THEN 'IN' WHEN type = 'withdraw' THEN 'OUT' ELSE NULL END")
        ]);

        // Drop the new column
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('type');
        });

        // Rename the old column to the original name
        Schema::table('transactions', function (Blueprint $table) {
            $table->renameColumn('old_type', 'type');
        });

        // Make the column non-nullable
        Schema::table('transactions', function (Blueprint $table) {
            $table->enum('type', ['IN', 'OUT'])->nullable(false)->change();
        });
    }
};
