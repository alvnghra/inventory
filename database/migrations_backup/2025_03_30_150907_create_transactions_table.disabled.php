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
            $table->foreignId('item_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('location_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['depo', 'withdraw', 'transfer', 'adjustment']);
            $table->integer('quantity');
            $table->timestamp('transaction_date')->useCurrent();
            $table->text('notes')->nullable();
            $table->string('nama', 255)->nullable();
            $table->date('tanggal')->nullable();
            $table->string('kasus', 255)->nullable();
            $table->text('bb')->nullable();
            $table->string('suspect_photo', 255)->nullable();
            $table->string('bb_photo', 255)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
