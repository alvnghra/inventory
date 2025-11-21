<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixMigrations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:migrations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix duplicated migrations by marking them as already run';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $duplicatedMigrations = [
            '2025_03_30_150852_create_items_table',
            '2025_03_30_150857_create_locations_table',
            '2025_03_30_150902_create_stock_levels_table',
            '2025_03_30_150907_create_transactions_table',
            '2025_03_30_150912_create_notifications_table',
            '2025_03_30_152233_modify_users_table_for_warehousing'
        ];

        foreach ($duplicatedMigrations as $migration) {
            // Check if migration already exists
            $exists = DB::table('migrations')->where('migration', $migration)->exists();
            
            if (!$exists) {
                // Add migration entry
                DB::table('migrations')->insert([
                    'migration' => $migration,
                    'batch' => 3, // Use batch 3 since we already have batch 1 and 2
                ]);
                
                $this->info("Added migration entry: {$migration}");
            } else {
                $this->info("Migration entry already exists: {$migration}");
            }
        }

        $this->info('All duplicate migrations have been fixed!');
        
        return Command::SUCCESS;
    }
} 