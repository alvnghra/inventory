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
        Schema::create('stock_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('reserved_quantity')->default(0); // Quantity reserved for outgoing orders
            $table->integer('available_quantity')->default(0); // quantity - reserved_quantity
            $table->string('bin_location')->nullable(); // Specific shelf/bin location within the warehouse
            $table->string('lot_number')->nullable(); // Batch/lot number
            $table->date('expiration_date')->nullable(); // For items with expiration dates
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('last_counted_at')->nullable(); // Last physical count date
            $table->foreignId('last_counted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            
            // Add a unique constraint to prevent duplicate entries
            $table->unique(['item_id', 'location_id', 'lot_number', 'expiration_date'], 'stock_unique');
        });

        // Create a table to track stock level history
        Schema::create('stock_level_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_level_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->integer('previous_quantity');
            $table->integer('new_quantity');
            $table->integer('change_quantity'); // Difference (can be positive or negative)
            $table->string('change_type'); // transaction, adjustment, count, etc.
            $table->unsignedBigInteger('transaction_id')->nullable(); // We'll add the foreign key later in a separate migration
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_level_history');
        Schema::dropIfExists('stock_levels');
    }
}; 