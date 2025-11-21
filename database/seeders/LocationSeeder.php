<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define the locations to seed
        $locations = [
            [
                'name' => 'Federal',
                'description' => 'Lokasi Federal',
                'is_active' => true,
            ],
            [
                'name' => 'Kanpus',
                'description' => 'Lokasi Kanpus',
                'is_active' => true,
            ]
        ];
        
        // Add or update each location
        foreach ($locations as $locationData) {
            Location::updateOrCreate(
                ['name' => $locationData['name']],
                $locationData
            );
        }
        
        // Remove any other locations that are not in our predefined list
        Location::whereNotIn('name', ['Federal', 'Kanpus'])->delete();
    }
} 