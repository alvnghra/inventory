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
        Schema::table('transaction_approvals', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->after('transaction_id');
                
            $table->timestamp('approved_at')
                ->nullable()
                ->after('notes');
                
            $table->text('admin_notes')
                ->nullable()
                ->after('notes');
                
            // Make approved_by nullable since it might be set later
            $table->foreignId('approved_by')
                ->nullable()
                ->change();
                
            // Make decision_date nullable since it might be set later
            $table->timestamp('decision_date')
                ->nullable()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_approvals', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropColumn('admin_notes');
            $table->dropColumn('approved_at');
            
            // Revert the nullable changes
            $table->foreignId('approved_by')
                ->nullable(false)
                ->change();
                
            $table->timestamp('decision_date')
                ->nullable(false)
                ->change();
        });
    }
};
