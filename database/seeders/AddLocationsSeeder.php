<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class AddLocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Tambahkan lokasi Federal
        Location::create([
            'name' => 'Federal',
            'code' => 'FEDERAL',
            'description' => 'Lokasi Federal',
            'is_active' => true,
        ]);

        // Tambahkan lokasi Kanpol
        Location::create([
            'name' => 'Kanpol',
            'code' => 'KANPOL',
            'description' => 'Lokasi Kantor Polisi',
            'is_active' => true,
        ]);

        $this->command->info('Lokasi Federal dan Kanpol berhasil ditambahkan!');
    }
}
