<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Transaction;
use App\Models\User;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Support\Facades\Log;

try {
    // Get first item
    $item = Item::first();
    if (!$item) {
        echo "No items found in database\n";
        exit(1);
    }
    
    // Get first location
    $location = Location::first();
    if (!$location) {
        echo "No locations found in database\n";
        exit(1);
    }
    
    // Get first user
    $user = User::first();
    if (!$user) {
        echo "No users found in database\n";
        exit(1);
    }
    
    echo "Creating test transaction with item: {$item->name}, location: {$location->name}, user: {$user->name}\n";
    
    // Create transaction
    $transaction = new Transaction();
    $transaction->item_id = $item->id;
    $transaction->location_id = $location->id;
    $transaction->quantity = 5;
    $transaction->type = 'depo';
    $transaction->notes = "Nama: Test User\nKasus: Test Case\nBB: Test Evidence\nFoto Suspect: https://via.placeholder.com/150\nFoto BB: https://via.placeholder.com/150";
    $transaction->transaction_date = now();
    $transaction->created_by = $user->id;
    $transaction->save();
    
    echo "Transaction created with ID: {$transaction->id}\n";
    echo "Discord webhook should have been triggered. Check logs.\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    Log::error("Discord test error: " . $e->getMessage());
} 