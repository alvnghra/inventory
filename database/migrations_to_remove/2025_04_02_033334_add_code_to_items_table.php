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
        Schema::table('items', function (Blueprint $table) {
            $table->string('code')->nullable()->after('name');
        });

        // Generate codes for existing items
        DB::table('items')->orderBy('id')->each(function ($item) {
            $nameParts = explode(' ', strtoupper($item->name));
            $code = '';
            
            if (count($nameParts) > 1) {
                // Multiple words, use first letter of each word (up to 3)
                foreach (array_slice($nameParts, 0, 3) as $part) {
                    $code .= substr($part, 0, 1);
                }
            } else {
                // Single word, use first 3 letters
                $code = substr(strtoupper($item->name), 0, 3);
            }
            
            // Fallback if code is still empty
            if (empty($code)) {
                $code = 'ITM' . $item->id;
            }
            
            DB::table('items')->where('id', $item->id)->update(['code' => $code]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('code');
        });
    }
};
