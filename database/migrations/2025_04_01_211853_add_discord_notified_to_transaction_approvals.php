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
            $table->boolean('discord_notified')->default(false)->after('admin_notes')
                ->comment('Flag to track if Discord notification has been sent');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transaction_approvals', function (Blueprint $table) {
            $table->dropColumn('discord_notified');
        });
    }
};
