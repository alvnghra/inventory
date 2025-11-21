<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\Location;
use App\Models\Item;
use App\Models\StockLevel;
use App\Models\Transaction;
use App\Models\User;

echo "Setting up test data for stock quantity fix...\n";

// First create test admin user
$user = User::where('email', 'admin@example.com')->first();

if (!$user) {
    $user = User::create([
        'username' => 'admin',
        'full_name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => Hash::make('password'),
        'role' => 'admin',
        'is_active' => true,
        'email_verified_at' => now(),
        'remember_token' => \Illuminate\Support\Str::random(10),
    ]);
    echo "Created admin user with ID: {$user->id}\n";
} else {
    echo "Using existing admin user with ID: {$user->id}\n";
}

// Create locations (Kanpus and Federal)
$kanpus = Location::firstOrCreate(
    ['name' => 'Kanpus'],
    [
        'description' => 'Kantor Pusat',
        'is_active' => true,
    ]
);
echo "Created/Found location Kanpus with ID: {$kanpus->id}\n";

$federal = Location::firstOrCreate(
    ['name' => 'Federal'],
    [
        'description' => 'Federal',
        'is_active' => true,
    ]
);
echo "Created/Found location Federal with ID: {$federal->id}\n";

// Create test items
$kecubung = Item::firstOrCreate(
    ['name' => 'KECUBUNG'],
    [
        'description' => 'Barang bukti narkotika jenis kecubung',
        'location_id' => $kanpus->id,
        'min_stock' => 5,
    ]
);
echo "Created/Found item KECUBUNG with ID: {$kecubung->id}\n";

$micin = Item::firstOrCreate(
    ['name' => 'MICIN'],
    [
        'description' => 'Barang bukti narkotika jenis micin',
        'location_id' => $federal->id,
        'min_stock' => 10,
    ]
);
echo "Created/Found item MICIN with ID: {$micin->id}\n";

// Clear all previous transactions and stock levels to start fresh
DB::statement('SET FOREIGN_KEY_CHECKS=0');
Transaction::truncate();
StockLevel::truncate();
DB::statement('SET FOREIGN_KEY_CHECKS=1');
echo "Cleared all previous transactions and stock levels\n";

// Now let's create transactions and see how they affect stock levels
echo "\nTESTING TRANSACTION/STOCK UPDATES:\n";
echo "==================================\n";

// Disable the observer temporarily to directly control stock levels
DB::table('stock_levels')->insert([
    [
        'item_id' => $kecubung->id,
        'location_id' => $kanpus->id,
        'quantity' => 0,
        'updated_by' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'item_id' => $kecubung->id,
        'location_id' => $federal->id,
        'quantity' => 0,
        'updated_by' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'item_id' => $micin->id,
        'location_id' => $kanpus->id,
        'quantity' => 0,
        'updated_by' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'item_id' => $micin->id,
        'location_id' => $federal->id,
        'quantity' => 0,
        'updated_by' => $user->id,
        'created_at' => now(),
        'updated_at' => now(),
    ],
]);
echo "Initialized all stock levels to 0\n";

// Function to display current stock levels
function displayStockLevels($itemName) {
    $item = Item::where('name', $itemName)->first();
    
    if (!$item) {
        echo "Item not found!\n";
        return;
    }
    
    $stockLevels = StockLevel::where('item_id', $item->id)->get();
    
    echo "Stock levels for $itemName:\n";
    foreach ($stockLevels as $stockLevel) {
        $location = Location::find($stockLevel->location_id);
        echo "- {$location->name}: {$stockLevel->quantity}\n";
    }
}

// Display initial stock levels
echo "\nINITIAL STOCK LEVELS:\n";
displayStockLevels('KECUBUNG');
displayStockLevels('MICIN');

// Create a test deposit transaction for KECUBUNG in Kanpus (100 units)
echo "\nCreating deposit transaction for KECUBUNG in Kanpus (100 units)...\n";
$transaction1 = Transaction::create([
    'item_id' => $kecubung->id,
    'location_id' => $kanpus->id,
    'quantity' => 100,
    'type' => 'depo',
    'notes' => 'Test deposit of KECUBUNG in Kanpus',
    'created_by' => $user->id,
    'transaction_date' => now(),
]);

// Display stock levels after first deposit
echo "\nSTOCK LEVELS AFTER FIRST DEPOSIT:\n";
displayStockLevels('KECUBUNG');
displayStockLevels('MICIN');

// Create another deposit transaction for KECUBUNG in Federal (200 units)
echo "\nCreating deposit transaction for KECUBUNG in Federal (200 units)...\n";
$transaction2 = Transaction::create([
    'item_id' => $kecubung->id,
    'location_id' => $federal->id,
    'quantity' => 200,
    'type' => 'depo',
    'notes' => 'Test deposit of KECUBUNG in Federal',
    'created_by' => $user->id,
    'transaction_date' => now(),
]);

// Display stock levels after second deposit
echo "\nSTOCK LEVELS AFTER SECOND DEPOSIT:\n";
displayStockLevels('KECUBUNG');
displayStockLevels('MICIN');

// Create a withdrawal transaction for KECUBUNG in Kanpus (50 units)
echo "\nCreating withdrawal transaction for KECUBUNG in Kanpus (50 units)...\n";
$transaction3 = Transaction::create([
    'item_id' => $kecubung->id,
    'location_id' => $kanpus->id,
    'quantity' => 50,
    'type' => 'withdraw',
    'notes' => 'Test withdrawal of KECUBUNG from Kanpus',
    'created_by' => $user->id,
    'transaction_date' => now(),
]);

// Display final stock levels
echo "\nFINAL STOCK LEVELS:\n";
displayStockLevels('KECUBUNG');
displayStockLevels('MICIN');

echo "\nTest completed. Please verify that the stock levels are as expected:\n";
echo "- KECUBUNG in Kanpus should be 50 (100 - 50)\n";
echo "- KECUBUNG in Federal should be 200\n";
echo "- MICIN in both locations should still be 0\n"; 