<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class ShowTableColumnsCommand extends Command
{
    protected $signature = 'table:columns {table}';
    protected $description = 'Display columns information for specified table';

    public function handle()
    {
        $table = $this->argument('table');
        $this->info("Showing columns for table: {$table}");
        
        // Check if table exists
        if (!Schema::hasTable($table)) {
            $this->error("Table '{$table}' does not exist in the database.");
            return 1;
        }
        
        // Get columns with their details using raw query
        $columns = DB::select("SHOW COLUMNS FROM {$table}");
        
        // Format the results
        $columnInfo = [];
        foreach ($columns as $column) {
            $columnInfo[] = [
                'Field' => $column->Field,
                'Type' => $column->Type,
                'Null' => $column->Null,
                'Key' => $column->Key,
                'Default' => $column->Default ?? 'NULL',
                'Extra' => $column->Extra
            ];
        }
        
        // Display as table
        $this->table(['Field', 'Type', 'Null', 'Key', 'Default', 'Extra'], $columnInfo);
        
        return 0;
    }
} 