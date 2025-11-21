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
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('filename');
            $table->string('original_filename'); // User's original file name
            $table->string('filepath'); // Storage path
            $table->string('mime_type')->nullable();
            $table->integer('file_size')->nullable(); // Size in bytes
            $table->string('file_type'); // 'image', 'document', 'video', etc.
            $table->text('description')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->morphs('attachable'); // Polymorphic relationship
            $table->boolean('is_public')->default(false); // Whether it can be accessed publicly
            $table->timestamps();
            $table->softDeletes();
            
            // Add indexes
            $table->index(['attachable_id', 'attachable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
}; 