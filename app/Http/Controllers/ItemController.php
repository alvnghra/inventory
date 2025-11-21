<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockLevel;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ItemController extends Controller
{
    /**
     * Display a listing of the items.
     */
    public function index(Request $request)
    {
        // Using Livewire component instead of direct query
        return view('items.index');
    }

    /**
     * Show the form for creating a new item.
     */
    public function create()
    {
        $locations = Location::all();
        return view('items.create', compact('locations'));
    }

    /**
     * Store a newly created item in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'locations' => 'required|array|min:1',
            'locations.*' => 'required|exists:locations,id',
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0'
        ]);

        DB::transaction(function () use ($request) {
            // Create the item - use the first location as default
            $item = Item::create([
                'name' => $request->name,
                'code' => $request->code,
                'description' => $request->description,
                'min_stock' => $request->min_stock
            ]);

            // Create stock levels for each location
            foreach ($request->locations as $index => $locationId) {
                if (!empty($locationId) && isset($request->quantities[$index]) && $request->quantities[$index] > 0) {
                    // Create attributes for stock level - handle both field name possibilities
                    $stockLevelData = [
                        'item_id' => $item->id,
                        'location_id' => $locationId,
                        'created_by' => auth()->id()
                    ];
                    
                    // Determine which field name to use for quantity (supporting both versions)
                    if (Schema::hasColumn('stock_levels', 'current_quantity')) {
                        $stockLevelData['current_quantity'] = $request->quantities[$index];
                    } else {
                        $stockLevelData['quantity'] = $request->quantities[$index];
                    }
                    
                    StockLevel::create($stockLevelData);
                }
            }
        });

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil dibuat');
    }

    /**
     * Display the specified item.
     */
    public function show(Item $item)
    {
        $item->load('locations');
        
        // Get transactions that have this item directly OR via transaction_items
        $transactionIds = DB::table('transaction_items')
            ->where('item_id', $item->id)
            ->pluck('transaction_id');

        // Get all transactions that involve this item (either directly or via transaction_items)
        $transactions = Transaction::where(function($query) use ($item, $transactionIds) {
                $query->whereHas('transactionItems', function($q) use ($item) {
                    $q->where('item_id', $item->id);
                })
                ->orWhereIn('id', $transactionIds);
            })
            ->with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
            ->latest('transaction_date')
            ->paginate(10);
        
        // Get locations (especially Kanpus and Kanpol)
        $locations = Location::all();
        
        // Pass stock levels for each location to the view
        $locationStockLevels = [];
        foreach ($locations as $location) {
            $locationStockLevels[$location->id] = $item->getStockQuantity($location->id);
        }
        
        return view('items.show', compact('item', 'transactions', 'locations', 'locationStockLevels'));
    }

    /**
     * Show the form for editing the specified item.
     */
    public function edit(Item $item)
    {
        $locations = Location::all();
        return view('items.edit', compact('item', 'locations'));
    }

    /**
     * Update the specified item in storage.
     */
    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:10',
            'description' => 'nullable|string',
            'min_stock' => 'required|integer|min:0'
        ]);

        $updateData = [
            'name' => $request->name,
            'code' => $request->code,
            'description' => $request->description,
            'min_stock' => $request->min_stock
        ];
        
        $item->update($updateData);

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil diperbarui');
    }

    /**
     * Remove the specified item from storage.
     */
    public function destroy(Item $item)
    {
        // Check if item has any transactions
        $hasTransactions = $item->transactions()->exists();
        
        if ($hasTransactions) {
            return redirect()->route('items.index')
                ->with('error', 'Item tidak dapat dihapus karena memiliki riwayat transaksi');
        }
        
        // Delete stock levels first
        $item->stockLevels()->delete();
        
        // Then delete the item
        $item->delete();

        return redirect()->route('items.index')
            ->with('success', 'Item berhasil dihapus');
    }
}
