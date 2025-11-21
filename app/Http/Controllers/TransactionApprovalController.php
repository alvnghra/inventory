<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\DiscordService;
use Illuminate\Support\Facades\Log;
use App\Models\StockLevel;
use App\Models\TransactionType;

class TransactionApprovalController extends Controller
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
     * Display a listing of pending transactions.
     */
    public function index(Request $request)
    {
        // Only admin and superadmin can access this page
        if (!Auth::user()->hasAnyRole(['admin', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        // Debug: Check available transaction types
        $transactionTypes = \App\Models\TransactionType::all()->pluck('name', 'id');
        
        // Debug: Check all transactions
        $allTransactions = Transaction::with(['transactionType'])->get();
        $pendingCount = Transaction::where('status', 'pending')->count();
        
        // Log for debugging
        Log::info('Approval page accessed', [
            'user_id' => Auth::id(),
            'transaction_types' => $transactionTypes,
            'all_transactions_count' => $allTransactions->count(),
            'pending_count' => $pendingCount,
            'has_status_column' => Schema::hasColumn('transactions', 'status'),
            'has_transaction_type_id' => Schema::hasColumn('transactions', 'transaction_type_id'),
            'pending_transaction_ids' => Transaction::where('status', 'pending')->pluck('id')->toArray()
        ]);
        
        // Continue with normal processing - simplified, don't check for old structure
        // Base query with common relations
        $baseQuery = Transaction::query()
            ->with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'approval.approver', 'transactionItems.item']);
            
        // Filter conditions common to all queries
        $dateFromFilter = function($query) use ($request) {
            if ($request->has('date_from') && $request->date_from) {
                $query->whereDate('transaction_date', '>=', $request->date_from);
            }
        };
        
        $dateToFilter = function($query) use ($request) {
            if ($request->has('date_to') && $request->date_to) {
                $query->whereDate('transaction_date', '<=', $request->date_to);
            }
        };
        
        $typeFilter = function($query) use ($request) {
            if ($request->has('type') && !empty($request->type)) {
                $type = strtolower($request->type);
                
                // Add more logging to help diagnose the issue
                Log::info('Filtering by transaction type', [
                    'requested_type' => $type,
                    'available_types' => TransactionType::select('id', 'name', 'code', 'movement_type')->get()->toArray()
                ]);
                
                // Try to find transaction type IDs using exact and flexible matching
                if ($type === 'depo' || $type === 'deposit') {
                    // Handle deposit/depo case
                    $query->where(function($q) {
                        $q->whereHas('transactionType', function($subq) {
                            $subq->where('name', 'deposit')
                                 ->orWhere('name', 'depo')
                                 ->orWhere('code', 'DEPO')
                                 ->orWhere('movement_type', 'IN');
                        })->orWhereExists(function($subq) {
                            $subq->from('transaction_types')
                                 ->whereColumn('transactions.transaction_type_id', 'transaction_types.id')
                                 ->where(function($innerq) {
                                    $innerq->where('name', 'deposit')
                                          ->orWhere('name', 'depo')
                                          ->orWhere('code', 'DEPO')
                                          ->orWhere('movement_type', 'IN');
                                 });
                        });
                    });
                } elseif ($type === 'withdraw' || $type === 'withdrawal') {
                    // Handle withdraw/withdrawal case
                    $query->where(function($q) {
                        $q->whereHas('transactionType', function($subq) {
                            $subq->where('name', 'withdrawal')
                                 ->orWhere('name', 'withdraw')
                                 ->orWhere('code', 'WITH')
                                 ->orWhere('code', 'WDRW')
                                 ->orWhere('movement_type', 'OUT');
                        })->orWhereExists(function($subq) {
                            $subq->from('transaction_types')
                                 ->whereColumn('transactions.transaction_type_id', 'transaction_types.id')
                                 ->where(function($innerq) {
                                    $innerq->where('name', 'withdrawal')
                                          ->orWhere('name', 'withdraw')
                                          ->orWhere('code', 'WITH')
                                          ->orWhere('code', 'WDRW')
                                          ->orWhere('movement_type', 'OUT');
                                 });
                        });
                    });
                }
                
                // Log the resulting query for debugging
                $sql = str_replace(['?'], ['\'%s\''], $query->toSql());
                $bindings = $query->getBindings();
                try {
                    $formattedSql = vsprintf($sql, $bindings);
                    Log::info('Transaction type filter SQL: ' . $formattedSql);
                } catch (\Exception $e) {
                    Log::info('Transaction type filter raw SQL: ' . $sql);
                    Log::info('Bindings: ', $bindings);
                }
            }
        };

        // Pending transactions - Logic improved to catch all pending cases
        $pendingQuery = clone $baseQuery;
        $pendingQuery->where('status', 'pending')
            ->latest('transaction_date');
            
        // Debug: Log the raw SQL for this query
        Log::info('Raw pending query: ' . $pendingQuery->toSql(), $pendingQuery->getBindings());

        // Add a secondary query to check if we're missing some transactions
        $allPendingTransactions = Transaction::where('status', 'pending')->get();
        Log::info('All pending transactions outside query builder', [
            'count' => $allPendingTransactions->count(),
            'ids' => $allPendingTransactions->pluck('id')->toArray(),
            'details' => $allPendingTransactions->map(function($t) {
                return [
                    'id' => $t->id,
                    'type' => $t->transaction_type_id,
                    'date' => $t->transaction_date,
                    'reference' => $t->reference_number,
                    'has_approval' => $t->approval()->exists(),
                    'approval_status' => optional($t->approval)->status,
                    'approval_decision' => optional($t->approval)->decision
                ];
            })->toArray()
        ]);
        
        // Apply filters to pending transactions
        $typeFilter($pendingQuery);
        $dateFromFilter($pendingQuery);
        $dateToFilter($pendingQuery);
        
        // Log the SQL query for debugging with values replaced
        $pendingSql = str_replace(['?'], ['\'%s\''], $pendingQuery->toSql());
        $pendingBindings = $pendingQuery->getBindings();
        try {
            $pendingSql = vsprintf($pendingSql, $pendingBindings);
            Log::info('Pending transactions SQL with values: ' . $pendingSql);
        } catch (\Exception $e) {
            Log::warning('Could not format SQL with bindings: ' . $e->getMessage());
            Log::info('Pending transactions raw SQL: ' . $pendingQuery->toSql());
            Log::info('Bindings: ', $pendingBindings);
        }
        
        $pendingTransactions = $pendingQuery->paginate(10, ['*'], 'pending_page');
        
        // Debug: Log what we got
        Log::info('Pending transactions in result', [
            'count' => $pendingTransactions->count(),
            'total' => $pendingTransactions->total(),
            'ids' => $pendingTransactions->pluck('id')->toArray(),
            'first_pending_item' => $pendingTransactions->isNotEmpty() ? [
                'id' => $pendingTransactions->first()->id,
                'status' => $pendingTransactions->first()->status,
                'type' => optional(optional($pendingTransactions->first())->transactionType)->name ?? 'unknown'
            ] : null
        ]);
        
        // Approved transactions
        $approvedQuery = clone $baseQuery;
        $approvedQuery->where('status', 'approved')
            ->latest('transaction_date');
            
        // Apply filters to approved transactions
        $typeFilter($approvedQuery);
        $dateFromFilter($approvedQuery);
        $dateToFilter($approvedQuery);
        
        $approvedTransactions = $approvedQuery->paginate(10, ['*'], 'approved_page');
        
        // Rejected transactions
        $rejectedQuery = clone $baseQuery;
        $rejectedQuery->where('status', 'rejected')
            ->latest('transaction_date');
            
        // Apply filters to rejected transactions
        $typeFilter($rejectedQuery);
        $dateFromFilter($rejectedQuery);
        $dateToFilter($rejectedQuery);
        
        $rejectedTransactions = $rejectedQuery->paginate(10, ['*'], 'rejected_page');
        
        return view('approvals.index', compact('pendingTransactions', 'approvedTransactions', 'rejectedTransactions'));
    }

    /**
     * Show a pending transaction.
     */
    public function show(Transaction $transaction)
    {
        // Only admin and superadmin can access this page
        if (!Auth::user()->hasAnyRole(['admin', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->status !== 'pending') {
            return redirect()->route('approvals.index')
                ->with('error', 'Transaksi ini sudah diproses.');
        }

        // Ensure we load the approver relation
        $transaction->load(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'approval.approver', 'transactionItems.item']);
        
        return view('approvals.show', compact('transaction'));
    }

    /**
     * Approve a transaction.
     */
    public function approve(Transaction $transaction, Request $request)
    {
        // Simple log
        Log::info('Approve request received', [
            'transaction_id' => $transaction->id,
            'method' => $request->method()
        ]);
        
        // Only admin and superadmin can approve transactions
        if (!Auth::user()->hasAnyRole(['admin', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->status !== 'pending') {
            return redirect()->route('approvals.index')
                ->with('error', 'Transaksi ini sudah diproses.');
        }

        try {
            DB::beginTransaction();
            
            // Ensure the approval record exists
            $approval = $transaction->approval;
            if (!$approval) {
                $approval = $transaction->approval()->create([
                    'status' => 'pending',
                    'decision' => 'approved',
                ]);
            }
            
            // Current timestamp for approval
            $approvalTime = now();
            
            // Update approval fields
            $approval->status = 'approved';
            $approval->decision = 'approved';
            $approval->approved_by = Auth::id();
            $approval->approved_at = $approvalTime;
            $approval->decision_date = $approvalTime;
            $approval->admin_notes = $request->input('admin_notes', 'Disetujui via link langsung');
            // Set discord_notified to false initially
            if (Schema::hasColumn('transaction_approvals', 'discord_notified')) {
                $approval->discord_notified = false;
            }
            $approval->save();
            
            // Update transaction status
            $transaction->status = 'approved';
            $transaction->save();
            
            // Update stock levels
            $this->updateStockLevels($transaction);
            
            // Log activity
            try {
                if (class_exists('App\Models\ActivityLog')) {
                    \App\Models\ActivityLog::create([
                        'user_id' => Auth::id(),
                        'activity' => 'Approved transaction #' . $transaction->id,
                    ]);
                }
            } catch (\Exception $logEx) {
                Log::warning('Failed to create activity log: ' . $logEx->getMessage());
            }
            
            // Send notification
            $notificationSent = $this->sendNotification($transaction, 'approved');
            
            // Update the discord_notified flag if notification was sent
            if ($notificationSent && Schema::hasColumn('transaction_approvals', 'discord_notified')) {
                $approval->discord_notified = true;
                $approval->save();
                
                Log::info('Updated discord_notified flag after sending notification', [
                    'transaction_id' => $transaction->id,
                    'approval_id' => $approval->id,
                    'discord_notified' => $approval->discord_notified
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('approvals.index')
                ->with('success', 'Transaksi berhasil disetujui.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error approving transaction: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Reject a transaction.
     */
    public function reject(Transaction $transaction, Request $request)
    {
        // Simple log
        Log::info('Reject request received', [
            'transaction_id' => $transaction->id,
            'method' => $request->method()
        ]);
        
        // Only admin and superadmin can reject transactions
        if (!Auth::user()->hasAnyRole(['admin', 'superadmin'])) {
            abort(403, 'Unauthorized action.');
        }

        if ($transaction->status !== 'pending') {
            return redirect()->route('approvals.index')
                ->with('error', 'Transaksi ini sudah diproses.');
        }

        try {
            DB::beginTransaction();
            
            // Ensure the approval record exists
            $approval = $transaction->approval;
            if (!$approval) {
                $approval = $transaction->approval()->create([
                    'status' => 'pending',
                    'decision' => 'pending',
                ]);
            }
            
            // Current timestamp for rejection
            $rejectionTime = now();
            
            // Update approval fields
            $approval->status = 'rejected';
            $approval->decision = 'rejected';
            $approval->approved_by = Auth::id();
            $approval->approved_at = $rejectionTime;
            $approval->decision_date = $rejectionTime;
            // Use admin_notes from request or default
            $approval->admin_notes = $request->input('admin_notes', 'Ditolak via link langsung');
            // Set discord_notified to false initially
            if (Schema::hasColumn('transaction_approvals', 'discord_notified')) {
                $approval->discord_notified = false;
            }
            $approval->save();
            
            // Update transaction status
            $transaction->status = 'rejected';
            $transaction->save();
            
            // Log activity
            try {
                if (class_exists('App\Models\ActivityLog')) {
                    \App\Models\ActivityLog::create([
                        'user_id' => Auth::id(),
                        'activity' => 'Rejected transaction #' . $transaction->id,
                    ]);
                }
            } catch (\Exception $logEx) {
                Log::warning('Failed to create activity log: ' . $logEx->getMessage());
            }
            
            // Send notification
            $notificationSent = $this->sendNotification($transaction, 'rejected');
            
            // Update the discord_notified flag if notification was sent
            if ($notificationSent && Schema::hasColumn('transaction_approvals', 'discord_notified')) {
                $approval->discord_notified = true;
                $approval->save();
                
                Log::info('Updated discord_notified flag after sending rejection notification', [
                    'transaction_id' => $transaction->id,
                    'approval_id' => $approval->id,
                    'discord_notified' => $approval->discord_notified
                ]);
            }
            
            DB::commit();
            
            return redirect()->route('approvals.index')
                ->with('success', 'Transaksi berhasil ditolak.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error rejecting transaction: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'exception' => $e,
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    /**
     * Update stock levels based on transaction approval
     */
    protected function updateStockLevels(Transaction $transaction)
    {
        try {
            // Load required relations if not already loaded
            if (!$transaction->relationLoaded('transactionType') || !$transaction->relationLoaded('transactionItems')) {
                $transaction->load(['transactionType', 'transactionItems.item']);
            }
            
            // Check transaction type
            $isDeposit = $transaction->isDeposit();
            $isWithdrawal = $transaction->isWithdrawal();
            
            // Handle multi-item transactions
            foreach ($transaction->transactionItems as $transactionItem) {
                $item = Item::findOrFail($transactionItem->item_id);
                
                if ($isDeposit && $transaction->destination_location_id) {
                    // For deposits, update destination location
                    $stockLevel = StockLevel::firstOrNew([
                        'item_id' => $transactionItem->item_id,
                        'location_id' => $transaction->destination_location_id
                    ]);
                    
                    $stockLevel->quantity = ($stockLevel->quantity ?? 0) + $transactionItem->quantity;
                    $stockLevel->updated_by = Auth::id();
                    $stockLevel->save();
                    
                } elseif ($isWithdrawal && $transaction->source_location_id) {
                    // For withdrawals, check and update source location
                    $stockLevel = StockLevel::where('item_id', $transactionItem->item_id)
                        ->where('location_id', $transaction->source_location_id)
                        ->first();
                    
                    if (!$stockLevel || $stockLevel->quantity < $transactionItem->quantity) {
                        throw new \Exception("Insufficient stock for item {$item->name} in source location");
                    }
                    
                    $stockLevel->quantity = max(0, $stockLevel->quantity - $transactionItem->quantity);
                    $stockLevel->updated_by = Auth::id();
                    $stockLevel->save();
                }
            }
            
            return true;
        } catch (\Exception $e) {
            \Log::error('Error updating stock levels: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }
    
    /**
     * Send notification about transaction approval/rejection
     */
    private function sendNotification(Transaction $transaction, string $status)
    {
        try {
            if (!$transaction || !$transaction->id) {
                return false;
            }
            
            if (!config('services.discord.enabled', true)) {
                return false;
            }
            
            if (!$transaction->relationLoaded('transactionType') || 
                !$transaction->relationLoaded('sourceLocation') || 
                !$transaction->relationLoaded('destinationLocation') ||
                !$transaction->relationLoaded('createdBy') ||
                !$transaction->relationLoaded('approval')) {
                
                $transaction->load([
                    'transactionType', 
                    'sourceLocation', 
                    'destinationLocation', 
                    'createdBy', 
                    'approval.approver',
                    'transactionItems.item'
                ]);
            }
            
            if (!$this->discordService) {
                return false;
            }
            
            return $this->discordService->sendTransactionApprovalWebhook($transaction, $status, Auth::user());
        } catch (\Exception $e) {
            return false;
        }
    }
}
