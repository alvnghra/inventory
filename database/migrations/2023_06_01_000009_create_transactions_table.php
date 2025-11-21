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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique(); // Auto-generated transaction ID
            $table->foreignId('transaction_type_id')->constrained();
            $table->foreignId('source_location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->foreignId('destination_location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'cancelled', 'completed'])->default('draft');
            $table->timestamp('transaction_date');
            $table->timestamp('expected_date')->nullable(); // For planned transactions
            $table->timestamp('completion_date')->nullable(); // When transaction was fully completed
            $table->text('notes')->nullable();
            $table->text('internal_notes')->nullable(); // Admin-only notes
            $table->string('external_reference')->nullable(); // Reference to external system
            $table->decimal('total_value', 15, 2)->default(0); // Total value of transaction
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });

        // Create transaction items table (replaces the direct item_id on transactions)
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('item_id')->constrained();
            $table->integer('quantity');
            $table->decimal('unit_value', 10, 2)->default(0); // Value per unit at transaction time
            $table->decimal('total_value', 15, 2)->default(0); // quantity * unit_value
            $table->string('lot_number')->nullable();
            $table->date('expiration_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        
        // Create transaction approvals table
        Schema::create('transaction_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->foreignId('approved_by')->constrained('users');
            $table->enum('decision', ['approved', 'rejected'])->default('approved');
            $table->text('notes')->nullable();
            $table->timestamp('decision_date');
            $table->timestamps();
        });
        
        // Create transaction attachments table
        Schema::create('transaction_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
            $table->string('filename');
            $table->string('filepath');
            $table->string('mime_type')->nullable();
            $table->integer('file_size')->nullable(); // Size in bytes
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_attachments');
        Schema::dropIfExists('transaction_approvals');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transactions');
    }
}; 