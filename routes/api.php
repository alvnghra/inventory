<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Add a test route to check items by location
Route::get('/test/items-by-location/{locationId}', function ($locationId) {
    $items = \App\Models\Item::all();
    $itemsWithStock = [];
    
    foreach ($items as $item) {
        $stockLevel = \App\Models\StockLevel::where('item_id', $item->id)
            ->where('location_id', $locationId)
            ->first();
        
        if ($stockLevel && $stockLevel->quantity > 0) {
            $item->current_stock = $stockLevel->quantity;
            $itemsWithStock[] = $item;
        }
    }
    
    return response()->json([
        'success' => true,
        'count' => count($itemsWithStock),
        'items' => $itemsWithStock
    ]);
});

// Add an API endpoint for getting item stock
Route::get('/items/{item}/stock', function ($itemId) {
    $item = \App\Models\Item::find($itemId);
    
    if (!$item) {
        return response()->json([
            'success' => false,
            'message' => 'Item not found',
            'stock' => 0
        ], 404);
    }
    
    // Get stock info from the Item model's method
    $stock = $item->getStockQuantity();
    
    return response()->json([
        'success' => true,
        'item_id' => $itemId,
        'item_name' => $item->name,
        'stock' => $stock ?? 0
    ]);
});

// Add a route to list all locations
Route::get('/test/locations', function() {
    $locations = \App\Models\Location::where('is_active', true)->get();
    return response()->json([
        'success' => true,
        'count' => $locations->count(),
        'locations' => $locations
    ]);
}); 