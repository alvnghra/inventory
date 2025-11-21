<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Location;

class ListLocationsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'locations:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'List all locations in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $locations = Location::all(['id', 'name', 'code', 'description', 'is_active']);
        
        $headers = ['ID', 'Name', 'Code', 'Description', 'Status'];
        
        $rows = [];
        foreach ($locations as $location) {
            $rows[] = [
                $location->id,
                $location->name,
                $location->code,
                $location->description,
                $location->is_active ? 'Active' : 'Inactive',
            ];
        }
        
        $this->table($headers, $rows);
        
        $this->info('Total locations: ' . $locations->count());
        
        return Command::SUCCESS;
    }
}
