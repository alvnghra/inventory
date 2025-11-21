<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Location;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\TransactionType;
use App\Models\StockLevel;
use App\Services\DiscordService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\StockLevelHistory;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class DepoController extends Controller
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
     * Display the deposit form
     */
    public function index(Request $request)
    {
        // Using Livewire component instead of direct query
        return view('depo.index');
    }

    /**
     * Show the form for creating a deposit
     */
    public function create()
    {
        $locations = Location::where('is_active', true)->get();
        $items = Item::all();
        return view('depo.create', compact('locations', 'items'));
    }

    /**
     * Get items by location (AJAX)
     */
    public function getItemsByLocation(Request $request)
    {
        $locationId = $request->input('location_id');
        
        // Debug log
        \Log::info('DepoController.getItemsByLocation called', [
            'location_id' => $locationId,
            'request_all' => $request->all()
        ]);
        
        if (!$locationId) {
            \Log::warning('No location ID provided');
            return response()->json([]);
        }
        
        // Get all items regardless of location
        $items = Item::all();
        
        \Log::info('Items found', [
            'count' => $items->count(),
            'items' => $items->pluck('name', 'id')
        ]);
        
        return response()->json(['count' => $items->count(), 'items' => $items]);
    }

    /**
     * Process the deposit
     */
    public function store(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $validated = $request->validate([
                'location_id' => 'required|exists:locations,id',
                'item_id' => 'required|array',
                'item_id.*' => 'required|exists:items,id',
                'quantity' => 'required|array',
                'quantity.*' => 'required|numeric|min:1',
                'nama' => 'required|string|max:255',
                'kasus' => 'required|string|max:1000',
                'bb' => 'required|string|max:1000',
                'suspect_photo' => 'nullable|string|max:1000',
                'bb_photo' => 'nullable|string|max:1000',
                'reference_number' => 'nullable|string|max:255',
                'is_strike' => 'nullable|boolean'
            ]);

            $transactionType = TransactionType::where(function($query) {
                $query->where('name', 'deposit')
                    ->orWhere('name', 'depo')
                    ->orWhere('code', 'DEPO');
            })->first();

            if (!$transactionType) {
                throw new \Exception('Transaction type not found');
            }

            $user = auth()->user();
            
            // All transactions should start as pending, regardless of user role
            $transactionStatus = 'pending';
            
            // Debug log for user
            \Log::info('Creating transaction with user:', [
                'user_id' => $user->id,
                'username' => $user->username,
                'auth_id' => auth()->id()
            ]);
            
            $notes = [];
            if ($request->filled('nama')) {
                $notes[] = "Nama: " . $request->nama;
            }
            if ($request->filled('kasus')) {
                $notes[] = "Kasus: " . $request->kasus;
            }
            if ($request->filled('bb')) {
                $notes[] = "BB: " . $request->bb;
            }
            if ($request->filled('suspect_photo')) {
                $notes[] = "Foto Suspect: " . $request->suspect_photo;
            }
            if ($request->filled('bb_photo')) {
                $notes[] = "Foto BB: " . $request->bb_photo;
            }

            // Get the first item to generate reference number
            $firstItem = Item::find($request->item_id[0]);
            if (!$firstItem) {
                throw new \Exception('Item not found');
            }

            // Generate reference number if not provided
            $referenceNumber = $request->reference_number;
            if (empty($referenceNumber)) {
                $referenceNumber = $firstItem->generateReferenceNumber('depo', $request->location_id);
            }

            $transaction = Transaction::create([
                'reference_number' => $referenceNumber,
                'transaction_type_id' => $transactionType->id,
                'destination_location_id' => $request->location_id,
                'status' => $transactionStatus,
                'transaction_date' => now(),
                'notes' => implode("\n", $notes),
                'created_by' => auth()->id(),
                'is_strike' => $request->boolean('is_strike', false)
            ]);

            $formattedItems = [];
            foreach ($request->item_id as $index => $itemId) {
                $quantity = $request->quantity[$index];
                
                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                    'notes' => 'Barang bukti dari tersangka'
                ]);
                
                $item = Item::find($itemId);
                if ($item) {
                    $formattedItems[] = "{$item->name} ({$quantity})";
                }
            }
            
            $formattedItems = implode("\n", $formattedItems);

            if ($transactionStatus === 'approved') {
                $this->processApprovedTransaction($transaction);
            } else {
                $this->createTransactionApproval($transaction);
            }

            if (app()->bound('App\Services\DiscordService')) {
                $discordService = app('App\Services\DiscordService');
                try {
                    $discordService->sendFromTransaction($transaction, true, $formattedItems);
                } catch (\Exception $e) {
                    // Silent fail for Discord notifications
                }
            }

            DB::commit();
            
            return redirect()->route('depo.index')
                ->with('success', 'Transaksi berhasil dibuat');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    private function processApprovedTransaction(Transaction $transaction)
    {
        // Implementation of processApprovedTransaction method
    }

    private function createTransactionApproval(Transaction $transaction)
    {
        return $transaction->approval()->create([
            'status' => 'pending',
            'decision' => 'approved',
            'notes' => 'Menunggu persetujuan admin',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Display the specified deposit transaction.
     */
    public function show(Transaction $transaction)
    {
        // Ensure the transaction is a deposit type
        if ($transaction->transactionType->name !== 'depo' && $transaction->transactionType->code !== 'DEPO') {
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
        \Log::info('Showing transaction:', [
            'transaction_id' => $transaction->id,
            'created_by_id' => $transaction->created_by,
            'created_by_user' => $transaction->createdBy ? [
                'id' => $transaction->createdBy->id,
                'username' => $transaction->createdBy->username
            ] : null
        ]);

        return view('depo.show', compact('transaction'));
    }
}
