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
        Schema::create('transaction_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique(); // Short code for the transaction type
            $table->text('description')->nullable();
            $table->string('movement_type'); // IN, OUT, TRANSFER, ADJUSTMENT
            $table->string('color_code')->nullable(); // For UI display
            $table->string('icon')->nullable(); // For UI display
            $table->boolean('requires_approval')->default(false);
            $table->boolean('affects_stock')->default(true);
            $table->boolean('is_system')->default(false); // Indicates if this is a system-defined type
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insert default transaction types
        DB::table('transaction_types')->insert([
            [
                'name' => 'Deposit',
                'code' => 'DEPO',
                'description' => 'Item deposit to inventory',
                'movement_type' => 'IN',
                'color_code' => '#2ecc71',
                'requires_approval' => true,
                'affects_stock' => true,
                'is_system' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Withdrawal',
                'code' => 'WITH',
                'description' => 'Item withdrawal from inventory',
                'movement_type' => 'OUT',
                'color_code' => '#e74c3c',
                'requires_approval' => true,
                'affects_stock' => true,
                'is_system' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Transfer',
                'code' => 'TRAN',
                'description' => 'Item transfer between locations',
                'movement_type' => 'TRANSFER',
                'color_code' => '#3498db',
                'requires_approval' => true,
                'affects_stock' => true,
                'is_system' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Adjustment',
                'code' => 'ADJ',
                'description' => 'Inventory adjustment',
                'movement_type' => 'ADJUSTMENT',
                'color_code' => '#f39c12',
                'requires_approval' => true,
                'affects_stock' => true,
                'is_system' => true,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_types');
    }
}; 