<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockLevel;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\TransactionItem;
use App\Services\DiscordService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\ActivityLog;

class WithdrawController extends Controller
{
    /**
     * The Discord service instance.
     */
    protected $discordService;

    /**
     * Create a new controller instance.
     */
    public function __construct(DiscordService $discordService)
    {
        $this->discordService = $discordService;
    }

    /**
     * Display the withdrawal form
     */
    public function index(Request $request)
    {
        // Using Livewire component instead of direct query
        return view('withdraw.index');
    }

    /**
     * Show the form for creating a withdrawal
     */
    public function create()
    {
        $locations = Location::where('is_active', true)->get();
        $items = Item::all();
        
        // Get items with stock information
        $itemsWithStock = [];
        foreach ($items as $item) {
            $stockInfo = [];
            foreach ($locations as $location) {
                $stockLevel = StockLevel::where('item_id', $item->id)
                    ->where('location_id', $location->id)
                    ->first();
                
                if ($stockLevel && $stockLevel->quantity > 0) {
                    $stockInfo[] = $location->name . ': ' . $stockLevel->quantity;
                }
            }
            
            if (!empty($stockInfo)) {
                $item->location_stock = implode(', ', $stockInfo);
                $itemsWithStock[] = $item;
            }
        }
        
        return view('withdraw.create', compact('locations', 'itemsWithStock'));
    }

    /**
     * Get items by location (AJAX)
     */
    public function getItemsByLocation(Request $request)
    {
        $locationId = $request->input('location_id');
        
        // Debug log
        \Log::info('WithdrawController.getItemsByLocation called', [
            'location_id' => $locationId,
            'request_all' => $request->all()
        ]);
        
        if (!$locationId) {
            \Log::warning('No location ID provided');
            return response()->json([]);
        }
        
        // Get items with stock for this location
        $items = Item::all();
        $itemsWithStock = [];
        
        foreach ($items as $item) {
            $stockLevel = StockLevel::where('item_id', $item->id)
                ->where('location_id', $locationId)
                ->first();
            
            if ($stockLevel && $stockLevel->quantity > 0) {
                $item->current_stock = $stockLevel->quantity;
                $itemsWithStock[] = $item;
            }
        }
        
        return response()->json([
            'count' => count($itemsWithStock),
            'items' => $itemsWithStock
        ]);
    }

    /**
     * Process the withdrawal
     */
    public function store(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'item_id' => 'required|array',
            'item_id.*' => 'required|exists:items,id',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
            'bb' => 'required|string|max:1000',
            'suspect_photo' => 'nullable|string|max:1000',
            'bb_photo' => 'nullable|string|max:1000',
            'reference_number' => 'nullable|string|max:255',
        ]);
        
        try {
            DB::beginTransaction();
            
            // Check stock for all items
            $itemsToWithdraw = [];
            foreach ($request->item_id as $index => $itemId) {
                $quantity = $request->quantity[$index];
                
                $stockLevel = StockLevel::where('item_id', $itemId)
                    ->where('location_id', $request->location_id)
                    ->lockForUpdate()
                    ->first();
                
                if (!$stockLevel) {
                    throw new \Exception("Item with ID {$itemId} not found in stock levels");
                }
                
                if ($stockLevel->quantity < $quantity) {
                    $item = Item::find($itemId);
                    $itemName = $item ? $item->name : "Item #{$itemId}";
                    throw new \Exception("Insufficient stock for {$itemName} in selected location. Available: {$stockLevel->quantity}, Requested: {$quantity}");
                }
                
                $itemsToWithdraw[] = [
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                    'stock_level' => $stockLevel
                ];
            }
            
            // Build notes with reason and photo URLs
            $notesArray = [];
            $notesArray[] = $request->bb; // Add the reason as the main content
            
            // Add photo URLs to notes if provided
            if ($request->filled('suspect_photo')) {
                $notesArray[] = "Foto Suspect: " . $request->suspect_photo;
            }
            if ($request->filled('bb_photo')) {
                $notesArray[] = "Foto BB: " . $request->bb_photo;
            }
            
            $notesText = implode("\n", $notesArray);
            
            // Get the transaction type ID for withdrawals
            $withdrawType = TransactionType::where('name', 'withdraw')
                ->orWhere('code', 'WDRW')
                ->first();
            
            if (!$withdrawType) {
                // Create the withdraw transaction type if it doesn't exist
                $withdrawType = TransactionType::create([
                    'name' => 'withdraw',
                    'display_name' => 'Withdrawal',
                    'movement_type' => 'OUT',
                    'description' => 'Outgoing transaction',
                    'code' => 'WDRW',
                    'is_active' => true,
                    'requires_approval' => true,
                ]);
            }
            
            // Get the first item to generate reference number
            $firstItem = Item::find($request->item_id[0]);
            if (!$firstItem) {
                throw new \Exception('Item not found');
            }
            
            // Create transaction record
            $transaction = new Transaction();
            $transaction->source_location_id = $request->location_id;
            $transaction->transaction_type_id = $withdrawType->id;
            $transaction->notes = $notesText;
            $transaction->transaction_date = now();
            $transaction->created_by = Auth::id();
            $transaction->status = 'pending';
            
            // Generate a reference number if not provided
            if (empty($request->reference_number)) {
                $transaction->reference_number = $firstItem->generateReferenceNumber('withdraw', $request->location_id);
            } else {
                $transaction->reference_number = $request->reference_number;
            }
            
            $transaction->save();
            
            // Create transaction items
            $formattedItems = [];
            foreach ($request->item_id as $index => $itemId) {
                $quantity = $request->quantity[$index];
                
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                    'notes' => 'Withdrawal'
                ]);
                
                $item = Item::find($itemId);
                if ($item) {
                    $formattedItems[] = "{$item->name} ({$quantity})";
                }
            }
            
            $formattedItems = implode("\n", $formattedItems);
            
            // Create an approval record
            $transaction->approval()->create([
                'status' => 'pending',
                'decision' => 'approved',
                'decision_date' => null,
            ]);
            
            // Send notification to Discord if service exists
            if (app()->bound('App\Services\DiscordService')) {
                $discordService = app('App\Services\DiscordService');
                try {
                    // Pass suspect_photo and bb_photo in the Discord notification
                    $discordService->sendWithdrawNotification(
                        $formattedItems,
                        $transaction->sourceLocation->name,
                        $transaction->getTotalQuantity(),
                        $request->bb,
                        $transaction->createdBy->full_name,
                        '', // No suspect name for withdrawals by default
                        '', // No case details for withdrawals by default
                        true, // Now we're sending multiple items
                        $request->suspect_photo ?? '',
                        $request->bb_photo ?? ''
                    );
                } catch (\Exception $e) {
                    // Silent fail for Discord notifications
                    Log::error('Discord notification failed: ' . $e->getMessage());
                }
            }
            
            DB::commit();
            
            return redirect()->route('approvals.index')
                ->with('success', 'Transaksi withdrawal berhasil dibuat dan menunggu persetujuan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Withdrawal Error: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified withdrawal transaction.
     */
    public function show(Transaction $transaction)
    {
        // Ensure the transaction is a withdraw type
        if ($transaction->transactionType->name !== 'withdraw' && $transaction->transactionType->code !== 'WDRW') {
            abort(404);
        }

        // Load necessary relationships
        $transaction->load([
            'transactionType',
            'sourceLocation',
            'destinationLocation',
            'createdBy',
            'transactionItems.item',
            'approval.approver'
        ]);

        // Debug log for loaded transaction
        \Log::info('Showing withdraw transaction:', [
            'transaction_id' => $transaction->id,
            'created_by_id' => $transaction->created_by,
            'created_by_user' => $transaction->createdBy ? [
                'id' => $transaction->createdBy->id,
                'username' => $transaction->createdBy->username
            ] : null
        ]);

        return view('withdraw.show', compact('transaction'));
    }

    /**
     * Approve a withdrawal transaction
     */
    public function approve(Transaction $transaction)
    {
        // Ensure the transaction is a withdraw type
        if ($transaction->transactionType->name !== 'withdraw' && $transaction->transactionType->code !== 'WDRW') {
            abort(404);
        }

        // Ensure the transaction is in pending status
        if ($transaction->status !== 'pending') {
            return redirect()->route('withdraw.show', $transaction)
                ->with('error', 'Transaksi sudah disetujui atau ditolak sebelumnya.');
        }

        // Ensure the user has permission to approve
        if (!auth()->user()->hasRole(['admin', 'manager', 'superadmin'])) {
            return redirect()->route('withdraw.show', $transaction)
                ->with('error', 'Anda tidak memiliki izin untuk menyetujui transaksi ini.');
        }

        try {
            DB::beginTransaction();

            // Update transaction status
            $transaction->status = 'approved';
            $transaction->save();

            // Update approval record
            if ($transaction->approval) {
                $transaction->approval->status = 'approved';
                $transaction->approval->approver_id = auth()->id();
                $transaction->approval->decision_date = now();
                $transaction->approval->save();
            }

            // Process stock updates for each item in the transaction
            foreach ($transaction->transactionItems as $transactionItem) {
                $stockLevel = StockLevel::where('item_id', $transactionItem->item_id)
                    ->where('location_id', $transaction->source_location_id)
                    ->lockForUpdate()
                    ->first();

                if (!$stockLevel) {
                    throw new \Exception("Stock level not found for item {$transactionItem->item_id} at location {$transaction->source_location_id}");
                }

                // Decrease stock quantity
                $stockLevel->quantity -= $transactionItem->quantity;
                $stockLevel->save();

                // Log the stock change
                $stockLevel->stockLevelHistories()->create([
                    'transaction_id' => $transaction->id,
                    'previous_quantity' => $stockLevel->quantity + $transactionItem->quantity,
                    'new_quantity' => $stockLevel->quantity,
                    'created_by' => auth()->id(),
                    'notes' => "Withdrawal approved by " . auth()->user()->username
                ]);
            }

            // Log the approval action
            ActivityLog::create([
                'user_id' => auth()->id(),
                'action' => 'approve_withdraw',
                'description' => "Approved withdrawal transaction #{$transaction->id}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('withdraw.show', $transaction)
                ->with('success', 'Transaksi withdraw berhasil disetujui.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error approving withdraw transaction: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('withdraw.show', $transaction)
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
