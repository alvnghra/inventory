<?php

namespace App\Observers;

use App\Models\Transaction;
use App\Models\Item;
use App\Models\StockLevel;
use App\Models\User;
use App\Models\Notification;
use App\Services\DiscordService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransactionObserver
{
    /**
     * Handle the Transaction "created" event.
     */
    public function created(Transaction $transaction): void
    {
        try {
            // Update stock levels if auto-approved (admin created)
            if ($transaction->status === 'approved') {
                DB::beginTransaction();
                try {
                    $this->updateStockLevels($transaction);
                    $this->checkLowStock($transaction);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Failed to update stock levels on transaction creation', [
                        'transaction_id' => $transaction->id,
                        'error' => $e->getMessage(),
                        'exception' => get_class($e),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]);
                    throw $e;
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in transaction observer created: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id ?? 'unknown',
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            throw $e;
        }
    }

    /**
     * Handle the Transaction "updated" event.
     */
    public function updated(Transaction $transaction): void
    {
        try {
            if ($transaction->isDirty('status')) {
                $shouldSendDiscord = $transaction->status === 'approved';
                
                if ($shouldSendDiscord) {
                    $this->sendDiscordNotification($transaction);
                    
                    if ($transaction->approval && Schema::hasColumn('transaction_approvals', 'discord_notified')) {
                        $transaction->approval->discord_notified = true;
                        $transaction->approval->save();
                    }
                }
            }
        } catch (\Exception $e) {
            Log::error('Error in transaction observer updated: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id ?? 'unknown',
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            throw $e; // Re-throw to ensure the error is not silently ignored
        }
    }

    /**
     * Handle the Transaction "deleted" event.
     */
    public function deleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "restored" event.
     */
    public function restored(Transaction $transaction): void
    {
        //
    }

    /**
     * Handle the Transaction "force deleted" event.
     */
    public function forceDeleted(Transaction $transaction): void
    {
        //
    }

    /**
     * Update stock levels based on transaction.
     */
    private function updateStockLevels(Transaction $transaction): void
    {
        try {
            // Load transactionItems if not already loaded
            if (!$transaction->relationLoaded('transactionItems')) {
                $transaction->load(['transactionItems.item', 'transactionType']);
            }
            
            // No transaction items, nothing to update
            if ($transaction->transactionItems->isEmpty()) {
                Log::info('No transaction items found, skipping stock update', ['transaction_id' => $transaction->id]);
                return;
            }
            
            // Validate transaction type and locations
            if (!$transaction->transactionType) {
                throw new \Exception('Transaction type not found for transaction ' . $transaction->id);
            }
            
            // Determine if this is a deposit, withdrawal, or transfer based on the transaction type
            $isDeposit = $transaction->isDeposit();
            $isWithdrawal = $transaction->isWithdrawal();
            $isTransfer = $transaction->isTransfer();
            
            // Validate required locations based on transaction type
            if ($isDeposit && !$transaction->destination_location_id) {
                throw new \Exception('Destination location required for deposit transaction ' . $transaction->id);
            }
            if ($isWithdrawal && !$transaction->source_location_id) {
                throw new \Exception('Source location required for withdrawal transaction ' . $transaction->id);
            }
            if ($isTransfer && (!$transaction->source_location_id || !$transaction->destination_location_id)) {
                throw new \Exception('Both source and destination locations required for transfer transaction ' . $transaction->id);
            }
            
            // Validate items exist and have valid quantities
            foreach ($transaction->transactionItems as $transactionItem) {
                if (!$transactionItem->item) {
                    throw new \Exception("Item not found for transaction item in transaction {$transaction->id}");
                }
                if ($transactionItem->quantity <= 0) {
                    throw new \Exception("Invalid quantity for item {$transactionItem->item->name} in transaction {$transaction->id}");
                }
            }
            
            Log::info('Updating stock levels', [
                'transaction_id' => $transaction->id,
                'transaction_type' => $transaction->transactionType->name ?? 'unknown',
                'is_deposit' => $isDeposit,
                'is_withdrawal' => $isWithdrawal,
                'is_transfer' => $isTransfer,
                'items_count' => $transaction->transactionItems->count()
            ]);
            
            // Wrap all stock level updates in a transaction
            DB::transaction(function() use ($transaction, $isDeposit, $isWithdrawal, $isTransfer) {
                foreach ($transaction->transactionItems as $transactionItem) {
                    $item_id = $transactionItem->item_id;
                    $quantity = $transactionItem->quantity;
                    
                    // For deposits, update destination location
                    if ($isDeposit && $transaction->destination_location_id) {
                        $stockLevel = StockLevel::lockForUpdate()->firstOrNew([
                            'item_id' => $item_id,
                            'location_id' => $transaction->destination_location_id
                        ]);
                        
                        $quantityBefore = $stockLevel->quantity ?? 0;
                        $stockLevel->quantity = ($stockLevel->quantity ?? 0) + $quantity;
                        $stockLevel->updated_by = $transaction->created_by;
                        $stockLevel->save();
                        
                        $this->logStockLevelHistory($stockLevel, $transaction, $quantityBefore, 'Deposit');
                    }
                    
                    // For withdrawals, update source location
                    if ($isWithdrawal && $transaction->source_location_id) {
                        $stockLevel = StockLevel::lockForUpdate()->firstOrNew([
                            'item_id' => $item_id,
                            'location_id' => $transaction->source_location_id
                        ]);
                        
                        $quantityBefore = $stockLevel->quantity ?? 0;
                        $stockLevel->quantity = max(0, ($stockLevel->quantity ?? 0) - $quantity);
                        $stockLevel->updated_by = $transaction->created_by;
                        $stockLevel->save();
                        
                        $this->logStockLevelHistory($stockLevel, $transaction, $quantityBefore, 'Withdrawal');
                    }
                    
                    // For transfers, update both source and destination locations
                    if ($isTransfer && $transaction->source_location_id && $transaction->destination_location_id) {
                        // Decrease from source
                        $sourceStockLevel = StockLevel::lockForUpdate()->firstOrNew([
                            'item_id' => $item_id,
                            'location_id' => $transaction->source_location_id
                        ]);
                        
                        $sourceQuantityBefore = $sourceStockLevel->quantity ?? 0;
                        $sourceStockLevel->quantity = max(0, ($sourceStockLevel->quantity ?? 0) - $quantity);
                        $sourceStockLevel->updated_by = $transaction->created_by;
                        $sourceStockLevel->save();
                        
                        $this->logStockLevelHistory($sourceStockLevel, $transaction, $sourceQuantityBefore, 'Transfer (source)');
                        
                        // Increase at destination
                        $destStockLevel = StockLevel::lockForUpdate()->firstOrNew([
                            'item_id' => $item_id,
                            'location_id' => $transaction->destination_location_id
                        ]);
                        
                        $destQuantityBefore = $destStockLevel->quantity ?? 0;
                        $destStockLevel->quantity = ($destStockLevel->quantity ?? 0) + $quantity;
                        $destStockLevel->updated_by = $transaction->created_by;
                        $destStockLevel->save();
                        
                        $this->logStockLevelHistory($destStockLevel, $transaction, $destQuantityBefore, 'Transfer (destination)');
                    }
                }
            });
            
            Log::info('Stock levels updated successfully', ['transaction_id' => $transaction->id]);
        } catch (\Exception $e) {
            Log::error('Failed to update stock levels', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            throw $e;
        }
    }

    /**
     * Check if the item is low on stock and create notifications.
     */
    private function checkLowStock(Transaction $transaction): void
    {
        // Load transactionItems if not already loaded
        if (!$transaction->relationLoaded('transactionItems')) {
            $transaction->load('transactionItems.item');
        }
        
        foreach ($transaction->transactionItems as $transactionItem) {
            $item = $transactionItem->item;
            
            // Skip if item doesn't have min_stock defined
            if (!$item || $item->min_stock <= 0) {
                continue;
            }
            
            // Determine which location to check
            $location_id = $transaction->isDeposit() 
                ? $transaction->destination_location_id
                : $transaction->source_location_id;
                
            if (!$location_id) {
                continue;
            }
            
            // Get current stock level
            $stockLevel = StockLevel::where('item_id', $item->id)
                ->where('location_id', $location_id)
                ->first();
            
            if ($stockLevel && $stockLevel->quantity <= $item->min_stock) {
                // Create notifications for admin and manager users
                $admins = User::whereIn('role', ['admin', 'manager'])->where('is_active', 1)->get();
                
                // Load the location information
                $location = $stockLevel->location;
                
                foreach ($admins as $admin) {
                    Notification::create([
                        'user_id' => $admin->id,
                        'message' => "Low stock alert for item {$item->name} at {$location->name}. Current stock: {$stockLevel->quantity}, Minimum: {$item->min_stock}",
                        'is_read' => false,
                        'type' => 'low_stock'
                    ]);
                }
            }
        }
    }

    /**
     * Send Discord notification for the transaction.
     */
    private function sendDiscordNotification(Transaction $transaction): void
    {
        try {
            if (!config('services.discord.enabled', true)) {
                return;
            }
            
            $discordService = app(DiscordService::class);
            
            $notes = $transaction->notes ?? '';
            $extraData = $this->parseNotesForDiscord($notes);
            
            foreach ($extraData as $key => $value) {
                $transaction->$key = $value;
            }
            
            if (!$transaction->relationLoaded('transactionItems')) {
                $transaction->load('transactionItems.item');
            }
            
            if (!$transaction->relationLoaded('sourceLocation')) {
                $transaction->load('sourceLocation');
            }
            
            if (!$transaction->relationLoaded('destinationLocation')) {
                $transaction->load('destinationLocation');
            }
            
            if (!$transaction->relationLoaded('createdBy')) {
                $transaction->load('createdBy');
            }
            
            if (!$transaction->relationLoaded('approval')) {
                $transaction->load('approval.approver');
            } else if ($transaction->approval && !$transaction->approval->relationLoaded('approver')) {
                $transaction->approval->load('approver');
            }
            
            // Format items for the notification
            $formattedItems = '';
            if ($transaction->transactionItems->isNotEmpty()) {
                $formattedItems = $transaction->transactionItems->map(function($item) {
                    return "{$item->item->name} ({$item->quantity})";
                })->join("\n");
            }
            
            if ($transaction->approval && $transaction->approval->approver) {
                $approver = $transaction->approval->approver;
                if (!empty($approver->username) && !empty($approver->full_name)) {
                    $transaction->approver_name = $approver->username . ' (' . $approver->full_name . ')';
                } elseif (!empty($approver->username)) {
                    $transaction->approver_name = $approver->username;
                } elseif (!empty($approver->full_name)) {
                    $transaction->approver_name = $approver->full_name;
                } else {
                    $transaction->approver_name = 'Belum disetujui';
                }
            } else {
                $transaction->approver_name = 'Belum disetujui';
            }
            
            $discordService->sendFromTransaction($transaction, true, $formattedItems);
        } catch (\Exception $e) {
            // Log the error but don't throw it
            \Log::error('Error sending Discord notification: ' . $e->getMessage(), [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Parse transaction notes to extract data for Discord
     * 
     * @param string $notes
     * @return array
     */
    private function parseNotesForDiscord(string $notes): array
    {
        $data = [];
        
        if (preg_match('/Nama:\s*(.*?)(?:\n|$)/i', $notes, $matches)) {
            $data['nama'] = trim($matches[1]);
        }
        
        if (preg_match('/Kasus:\s*(.*?)(?:\n|$)/i', $notes, $matches)) {
            $data['kasus'] = trim($matches[1]);
        }
        
        if (preg_match('/BB:\s*(.*?)(?:\n|$)/i', $notes, $matches)) {
            $data['bb'] = trim($matches[1]);
        }
        
        if (preg_match('/Foto Suspect:\s*(.*?)(?:\n|$)/i', $notes, $matches)) {
            $data['suspect_photo'] = trim($matches[1]);
        }
        
        if (preg_match('/Foto BB:\s*(.*?)(?:\n|$)/i', $notes, $matches)) {
            $data['bb_photo'] = trim($matches[1]);
        }
        
        return $data;
    }

    private function logStockLevelHistory($stockLevel, $transaction, $quantityBefore, $type): void
    {
        if (!class_exists('App\Models\StockLevelHistory')) {
            return;
        }

        try {
            \App\Models\StockLevelHistory::create([
                'stock_level_id' => $stockLevel->id,
                'transaction_id' => $transaction->id,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $stockLevel->quantity,
                'notes' => "{$type}: {$transaction->reference_number}",
                'created_by' => $transaction->created_by
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to create stock level history for {$type}", [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction->id,
                'stock_level_id' => $stockLevel->id,
                'quantity_before' => $quantityBefore,
                'quantity_after' => $stockLevel->quantity
            ]);
            // Don't throw the exception as stock level history is not critical
        }
    }
}
