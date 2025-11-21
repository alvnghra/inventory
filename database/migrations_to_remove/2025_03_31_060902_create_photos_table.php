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
        // Only create the table if it doesn't already exist
        if (!Schema::hasTable('photos')) {
            Schema::create('photos', function (Blueprint $table) {
                $table->id();
                $table->string('filename')->nullable();
                $table->string('path')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('photoable_id')->nullable();
                $table->string('photoable_type')->nullable();
                $table->timestamps();
                
                // Add index for polymorphic relationship
                $table->index(['photoable_id', 'photoable_type']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
