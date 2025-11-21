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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique()->nullable(); // Stock Keeping Unit
            $table->string('barcode')->unique()->nullable(); // UPC/EAN barcode
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('item_categories')->onDelete('set null');
            $table->string('unit_of_measure')->default('pcs'); // pieces, kg, liters, etc.
            $table->decimal('unit_value', 10, 2)->default(0); // Value per unit for accounting
            $table->string('dimensions')->nullable(); // Product dimensions
            $table->decimal('weight', 8, 2)->nullable(); // Product weight
            $table->integer('min_stock')->default(0); // Minimum stock level (reorder point)
            $table->integer('max_stock')->nullable(); // Maximum stock level
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });

        // Create a tags table for items
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        // Create a pivot table for item tags
        Schema::create('item_tag', function (Blueprint $table) {
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('tag_id')->constrained()->onDelete('cascade');
            $table->primary(['item_id', 'tag_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('item_tag');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('items');
    }
}; 