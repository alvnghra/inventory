<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Transaction;
use App\Models\Location;
use App\Models\TransactionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\StockLevel;
use App\Models\User;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index(Request $request)
    {
        $query = Transaction::query()
            ->with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
            ->latest('transaction_date');
        
        // Filter by location
        if ($request->has('location_id') && $request->location_id) {
            $query->where(function($q) use ($request) {
                $q->where('source_location_id', $request->location_id)
                  ->orWhere('destination_location_id', $request->location_id);
            });
        }
        
        // Filter by item
        if ($request->has('item_id') && $request->item_id) {
            $query->whereHas('transactionItems', function($q) use ($request) {
                $q->where('item_id', $request->item_id);
            });
        }
        
        // Filter by type
        if ($request->has('type') && in_array($request->type, ['depo', 'withdraw'])) {
            // Get the transaction type ID that matches the requested type (more flexible matching)
            $transactionTypeId = TransactionType::where('name', $request->type)
                                              ->orWhere('name', 'like', $request->type)
                                              ->orWhere('code', 'like', '%' . strtoupper($request->type) . '%')
                                              ->value('id');
            
            if ($transactionTypeId) {
                $query->where('transaction_type_id', $transactionTypeId);
            } else {
                // Fallback to the existing whereHas condition if no exact match is found
                $query->whereHas('transactionType', function($q) use ($request) {
                    $q->where('name', $request->type)
                      ->orWhere('movement_type', $request->type === 'depo' ? 'IN' : 'OUT');
                });
            }
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        
        $transactions = $query->paginate(15);
        $locations = Location::where('is_active', true)->get();
        $items = Item::all();
        $transactionTypes = TransactionType::where('is_active', true)->get();
        
        return view('transactions.index', compact('transactions', 'locations', 'items', 'transactionTypes'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $items = Item::all();
        $locations = Location::where('is_active', true)->get();
        
        return view('transactions.create', compact('items', 'locations'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        // Verify that only superadmins can add or reduce stock directly from item detail page
        if (
            ($request->filled('item_id') && !$request->filled('items')) && 
            !auth()->user()->hasRole('superadmin')
        ) {
            return redirect()->back()->with('error', 'Hanya superadmin yang dapat menambah atau mengurangi stok secara langsung.');
        }

        $request->validate([
            'item_id' => 'required|exists:items,id',
            'location_id' => 'required|exists:locations,id',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:depo,withdraw',
            'notes' => 'nullable|string',
            'reference_number' => 'nullable|string|max:255',
            // Additional fields for better organization
            'nama' => 'nullable|string|max:255',
            'kasus' => 'nullable|string',
            'bb' => 'nullable|string',
            'suspect_photo' => 'nullable|string|max:1000',
            'bb_photo' => 'nullable|string|max:1000',
        ]);
        
        $item = Item::findOrFail($request->item_id);
        $locationId = $request->location_id;
        
        // Find or create the transaction type
        $transactionType = TransactionType::where('name', $request->type)
            ->orWhere('code', $request->type === 'depo' ? 'DEPO' : 'WDRW')
            ->first();
            
        if (!$transactionType) {
            // Create the transaction type if it doesn't exist
            $transactionType = TransactionType::create([
                'name' => $request->type === 'depo' ? 'Deposit' : 'Withdrawal',
                'movement_type' => $request->type === 'depo' ? 'IN' : 'OUT',
                'description' => $request->type === 'depo' ? 'Incoming transaction' : 'Outgoing transaction',
                'code' => $request->type === 'depo' ? 'DEPO' : 'WDRW',
                'is_active' => true,
                'requires_approval' => true,
            ]);
        }
        
        // If type is withdraw, check if there's enough stock IN THE SPECIFIC LOCATION
        if ($request->type === 'withdraw') {
            $currentStock = $item->getStockQuantity($locationId);
            
            if ($currentStock < $request->quantity) {
                return redirect()->back()->with('error', 'Stok di lokasi ini tidak mencukupi untuk transaksi keluar. Stok saat ini: ' . $currentStock)->withInput();
            }
        }
        
        try {
            DB::beginTransaction();
            
            // Build notes with all the details
            $notesArray = [];
            
            // Add additional structured fields
            if ($request->filled('nama')) {
                $notesArray[] = "Nama: " . $request->nama;
            }
            
            if ($request->filled('kasus')) {
                $notesArray[] = "Kasus: " . $request->kasus;
            }
            
            if ($request->filled('bb')) {
                $notesArray[] = "BB: " . $request->bb;
            }
            
            if ($request->filled('suspect_photo')) {
                $notesArray[] = "Foto Suspect: " . $request->suspect_photo;
            }
            
            if ($request->filled('bb_photo')) {
                $notesArray[] = "Foto BB: " . $request->bb_photo;
            }
            
            // Add any additional notes
            if ($request->filled('notes')) {
                $notesArray[] = $request->notes;
            }
            
            // Join all notes with newlines
            $notesText = implode("\n", array_filter($notesArray));

            // Create the transaction record
            $transaction = new Transaction();
            $transaction->transaction_type_id = $transactionType->id;
            $transaction->notes = $notesText;
            $transaction->transaction_date = now();
            $transaction->created_by = Auth::id();
            $transaction->status = 'pending'; // Set initial status as pending
            
            // Set source or destination location based on transaction type
            if ($request->type === 'depo') {
                $transaction->destination_location_id = $locationId;
            } else {
                $transaction->source_location_id = $locationId;
            }
            
            // Generate reference number if not provided
            if (empty($request->reference_number)) {
                $transaction->reference_number = $item->generateReferenceNumber($request->type, $locationId);
            } else {
                $transaction->reference_number = $request->reference_number;
            }
            
            $transaction->save();
            
            // Create the transaction item
            $transaction->transactionItems()->create([
                'item_id' => $request->item_id,
                'quantity' => $request->quantity
            ]);
            
            // Create an approval record
            $transaction->approval()->create([
                'status' => 'pending',
                'decision' => 'pending',
                'decision_date' => null,
            ]);
            
            DB::commit();
            
            return redirect()->route('approvals.index')
                ->with('success', 'Transaksi berhasil dibuat dan menunggu persetujuan.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        // Ensure we eagerly load all related models including the approver relation
        $transaction->load(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'approval.approver', 'transactionItems.item']);
        
        // Check if JSON format is requested (for modal in dashboard)
        if (request()->has('format') && request()->format === 'json') {
            $location = '';
            if ($transaction->isDeposit()) {
                $location = $transaction->destinationLocation ? $transaction->destinationLocation->name : 'Unknown';
            } elseif ($transaction->isWithdrawal()) {
                $location = $transaction->sourceLocation ? $transaction->sourceLocation->name : 'Unknown';
            } else {
                $location = $transaction->sourceLocation ? $transaction->sourceLocation->name : 
                    ($transaction->destinationLocation ? $transaction->destinationLocation->name : 'Unknown');
            }
            
            $item = $transaction->transactionItems->isNotEmpty() ? $transaction->transactionItems->first()->item : null;
            
            return response()->json([
                'id' => $transaction->id,
                'transaction_type' => [
                    'id' => $transaction->transactionType->id,
                    'name' => $transaction->transactionType->name,
                    'movement_type' => $transaction->transactionType->movement_type
                ],
                'item_id' => $item ? $item->id : null,
                'item_name' => $item ? $item->name : 'Unknown',
                'source_location' => $transaction->sourceLocation ? $transaction->sourceLocation->name : null,
                'destination_location' => $transaction->destinationLocation ? $transaction->destinationLocation->name : null,
                'location' => $location,
                'quantity' => $transaction->getTotalQuantity(),
                'status' => $transaction->status,
                'notes' => $transaction->notes,
                'reference_number' => $transaction->reference_number,
                'transaction_date' => $transaction->transaction_date->format('d M Y H:i'),
                'created_by' => $transaction->created_by,
                'created_by_name' => $transaction->createdBy ? $transaction->createdBy->username : 'Unknown',
                'approved_at' => $transaction->approval && $transaction->approval->approved_at ? 
                    $transaction->approval->approved_at->format('d M Y H:i') : null,
                'approved_by_name' => $transaction->approval && $transaction->approval->approver ? 
                    $transaction->approval->approver->username : null,
                'is_strike' => (bool)$transaction->is_strike,
            ]);
        }
        
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Generate transaction report.
     */
    public function report(Request $request)
    {
        // Check for any transaction types in the database and their exact names
        $availableTransactionTypes = TransactionType::select('id', 'name', 'code')->get();
        
        $query = Transaction::with([
            'transactionType', 
            'sourceLocation', 
            'destinationLocation', 
            'createdBy', 
            'transactionItems.item',
            'approval.approver'
        ])->latest('transaction_date');
        
        // Filter by location
        if ($request->has('location_id') && $request->location_id) {
            $query->where(function($q) use ($request) {
                $q->where('source_location_id', $request->location_id)
                  ->orWhere('destination_location_id', $request->location_id);
            });
        }
        
        // Filter by transaction type - Improved with more flexible matching
        if ($request->has('type') && $request->type) {
            // Get the transaction type ID that matches the requested type (more flexible matching)
            $transactionTypeId = TransactionType::where('name', $request->type)
                                              ->orWhere('name', 'like', $request->type)
                                              ->orWhere('code', 'like', '%' . strtoupper($request->type) . '%')
                                              ->value('id');
            
            if ($transactionTypeId) {
                $query->where('transaction_type_id', $transactionTypeId);
            } else {
                // Fallback to the existing whereHas condition if no exact match is found
                $query->whereHas('transactionType', function($q) use ($request) {
                    $q->where('name', $request->type)
                      ->orWhere('movement_type', $request->type === 'depo' ? 'IN' : 'OUT');
                });
            }
        } elseif ($request->has('transaction_type_id') && $request->transaction_type_id) {
            // Keep backward compatibility with transaction_type_id parameter
            $query->where('transaction_type_id', $request->transaction_type_id);
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        
        // Filter by item - Add missing filter from other methods
        if ($request->has('item_id') && $request->item_id) {
            $query->whereHas('transactionItems', function($q) use ($request) {
                $q->where('item_id', $request->item_id);
            });
        }
        
        $transactions = $query->get()->map(function($transaction) {
            // Get location based on transaction type
            $location = '';
            if ($transaction->transactionType->movement_type === 'IN') {
                $location = optional($transaction->destinationLocation)->name ?? 'Unknown';
            } else {
                $location = optional($transaction->sourceLocation)->name ?? 'Unknown';
            }

            // Format items with complete details
            $items = $transaction->transactionItems->map(function($item) {
                return [
                    'id' => $item->item->id,
                    'name' => $item->item->name,
                    'quantity' => $item->quantity,
                    'unit_value' => $item->unit_value ?? 0,
                    'total_value' => $item->total_value ?? 0,
                    'lot_number' => $item->lot_number ?? '-',
                ];
            });

            // Calculate total quantity from transaction items
            $totalQuantity = $transaction->transactionItems->sum('quantity');

            // Parse structured notes using regex for better extraction of multiline content
            $notesArray = [];
            
            if (!empty($transaction->notes)) {
                // Use regex to extract sections while preserving newlines
                preg_match('/Nama: (.+?)(?=\n|$)/', $transaction->notes, $namaMatch);
                preg_match('/Kasus: (.+?)(?=\n|$)/', $transaction->notes, $kasusMatch);
                preg_match('/BB: ([\s\S]+?)(?=\nFoto Suspect:|$)/', $transaction->notes, $bbMatch);
                preg_match('/Foto Suspect: (.+?)(?=\n|$)/', $transaction->notes, $suspectPhotoMatch);
                preg_match('/Foto BB: (.+?)(?=\n|$)/', $transaction->notes, $bbPhotoMatch);
                
                // Store extracted data in the array
                if (!empty($namaMatch[1])) {
                    $notesArray['nama'] = trim($namaMatch[1]);
                }
                
                if (!empty($kasusMatch[1])) {
                    $notesArray['kasus'] = trim($kasusMatch[1]);
                }
                
                if (!empty($bbMatch[1])) {
                    $notesArray['bb'] = trim($bbMatch[1]);
                }
                
                if (!empty($suspectPhotoMatch[1])) {
                    $notesArray['suspect_photo'] = trim($suspectPhotoMatch[1]);
                }
                
                if (!empty($bbPhotoMatch[1])) {
                    $notesArray['bb_photo'] = trim($bbPhotoMatch[1]);
                }
                
                // Extract any additional content not captured by the above patterns
                if (preg_match('/(?:Foto BB:[^\n]*\n)([\s\S]+)/', $transaction->notes, $additionalMatch)) {
                    $notesArray['additional'] = trim($additionalMatch[1]);
                }
            }

            // Format dates with null checks
            $transactionDate = $transaction->transaction_date ? 
                $transaction->transaction_date->format('d M Y H:i') : 
                ($transaction->created_at ? $transaction->created_at->format('d M Y H:i') : '-');

            return [
                'id' => $transaction->id,
                'date' => $transactionDate,
                'items' => $items,
                'location' => $location,
                'type' => [
                    'name' => $transaction->transactionType->name,
                    'display_name' => $transaction->transactionType->name,
                    'movement_type' => $transaction->transactionType->movement_type,
                    'code' => $transaction->transactionType->code
                ],
                'quantity' => $totalQuantity,
                'created_by' => [
                    'id' => $transaction->createdBy->id ?? null,
                    'username' => $transaction->createdBy->username ?? 'Unknown',
                    'full_name' => $transaction->createdBy->name ?? $transaction->createdBy->username ?? 'Unknown'
                ],
                'reference_number' => $transaction->reference_number,
                'notes' => $notesArray,
                'approval' => [
                    'status' => optional($transaction->approval)->status ?? 'pending',
                    'decision' => optional($transaction->approval)->decision,
                    'decision_date' => optional($transaction->approval)->decision_date ? 
                        $transaction->approval->decision_date->format('d M Y H:i') : null,
                    'approver' => optional($transaction->approval)->approver ? [
                        'id' => $transaction->approval->approver->id,
                        'username' => $transaction->approval->approver->username,
                        'full_name' => $transaction->approval->approver->name ?? $transaction->approval->approver->username
                    ] : null
                ]
            ];
        });
        
        // Calculate summary
        $summary = [
            'total_transactions' => $transactions->count(),
            'total_in' => $transactions->where('type.movement_type', 'IN')->count(),
            'total_out' => $transactions->where('type.movement_type', 'OUT')->count(),
            'total_quantity_in' => $transactions->where('type.movement_type', 'IN')->sum('quantity'),
            'total_quantity_out' => $transactions->where('type.movement_type', 'OUT')->sum('quantity'),
            'total_strike' => $transactions->where('is_strike', true)->count()
        ];
        
        $locations = Location::where('is_active', true)->get();
        $transactionTypes = TransactionType::where('is_active', true)->get();
        $items = Item::all();
        
        return view('transactions.report', compact('transactions', 'locations', 'transactionTypes', 'summary', 'items', 'availableTransactionTypes'));
    }

    /**
     * Display transaction history in chronological order.
     */
    public function history(Request $request)
    {
        $query = Transaction::query()
            ->with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
            ->latest('transaction_date');
        
        // Filter by location
        if ($request->has('location_id') && $request->location_id) {
            $query->where(function($q) use ($request) {
                $q->where('source_location_id', $request->location_id)
                  ->orWhere('destination_location_id', $request->location_id);
            });
        }
        
        // Filter by transaction item
        if ($request->has('item_id') && $request->item_id) {
            $query->whereHas('transactionItems', function($q) use ($request) {
                $q->where('item_id', $request->item_id);
            });
        }
        
        // Filter by transaction type
        if ($request->has('type') && in_array($request->type, ['depo', 'withdraw'])) {
            // Get the transaction type ID that matches the requested type (more flexible matching)
            $transactionTypeId = TransactionType::where('name', $request->type)
                                              ->orWhere('name', 'like', $request->type)
                                              ->orWhere('code', 'like', '%' . strtoupper($request->type) . '%')
                                              ->value('id');
            
            if ($transactionTypeId) {
                $query->where('transaction_type_id', $transactionTypeId);
            } else {
                // Fallback to the existing whereHas condition if no exact match is found
                $query->whereHas('transactionType', function($q) use ($request) {
                    $q->where('name', $request->type)
                      ->orWhere('movement_type', $request->type === 'depo' ? 'IN' : 'OUT');
                });
            }
        }
        
        // Filter by created_by name
        if ($request->has('created_by') && $request->created_by) {
            $query->whereHas('createdBy', function($q) use ($request) {
                $q->where('full_name', 'LIKE', '%' . $request->created_by . '%')
                  ->orWhere('username', 'LIKE', '%' . $request->created_by . '%');
            });
        }
        
        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('transaction_date', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('transaction_date', '<=', $request->date_to);
        }
        
        $transactions = $query->paginate(15)->withQueryString();
        $locations = Location::where('is_active', true)->get();
        $items = Item::all();
        $transactionTypes = TransactionType::where('is_active', true)->get();
        
        return view('transactions.history', compact('transactions', 'locations', 'items', 'transactionTypes'));
    }

    /**
     * Get transaction details in JSON format
     */
    public function getDetails(Transaction $transaction)
    {
        // Load transaction with related models
        $transaction->load([
            'transactionType', 
            'sourceLocation', 
            'destinationLocation', 
            'createdBy', 
            'transactionItems.item'
        ]);
        
        $items = [];
        
        // Get items from transactionItems
        if ($transaction->transactionItems->count() > 0) {
            foreach ($transaction->transactionItems as $transactionItem) {
                $items[] = [
                    'id' => $transactionItem->item->id,
                    'name' => $transactionItem->item->name,
                    'quantity' => $transactionItem->quantity,
                    'unit_value' => $transactionItem->unit_value,
                    'total_value' => $transactionItem->total_value,
                    'lot_number' => $transactionItem->lot_number,
                    'expiration_date' => $transactionItem->expiration_date ? $transactionItem->expiration_date->format('Y-m-d') : null,
                ];
            }
        }
        
        // Format date for display
        $date = $transaction->transaction_date 
            ? $transaction->transaction_date->format('d M Y H:i') . ' WIB'
            : ($transaction->created_at ? $transaction->created_at->format('d M Y H:i') . ' WIB' : '-');
        
        return response()->json([
            'id' => $transaction->id,
            'reference_number' => $transaction->reference_number,
            'transaction_type' => [
                'id' => $transaction->transactionType->id,
                'name' => $transaction->transactionType->name,
                'code' => $transaction->transactionType->code,
                'movement_type' => $transaction->transactionType->movement_type,
            ],
            'status' => $transaction->status,
            'date' => $date,
            'source_location' => $transaction->sourceLocation ? $transaction->sourceLocation->name : null,
            'destination_location' => $transaction->destinationLocation ? $transaction->destinationLocation->name : null,
            'user' => $transaction->createdBy ? $transaction->createdBy->username : '-',
            'items' => $items,
            'notes' => $transaction->notes,
            'internal_notes' => $transaction->internal_notes,
            'external_reference' => $transaction->external_reference,
            'total_value' => $transaction->total_value,
            'is_strike' => (bool)$transaction->is_strike,
        ]);
    }

    /**
     * Get transaction details for AJAX request
     */
    public function details(Transaction $transaction)
    {
        $transaction->load([
            'transactionType',
            'sourceLocation',
            'destinationLocation',
            'createdBy',
            'transactionItems.item',
            'approval'
        ]);

        return response()->json([
            'id' => $transaction->id,
            'type' => $transaction->transactionType->name,
            'transaction_date' => $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : $transaction->created_at->format('d M Y H:i'),
            'created_by' => [
                'id' => $transaction->createdBy->id,
                'full_name' => $transaction->createdBy->full_name
            ],
            'location' => $transaction->isDeposit() ? $transaction->destinationLocation : $transaction->sourceLocation,
            'status' => $transaction->status,
            'notes' => $transaction->notes,
            'transaction_items' => $transaction->transactionItems->map(function($item) {
                return [
                    'id' => $item->id,
                    'item' => [
                        'id' => $item->item->id,
                        'name' => $item->item->name
                    ],
                    'quantity' => $item->quantity
                ];
            })
        ]);
    }
} 