<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\TransactionApproval;
use App\Models\TransactionItem;
use App\Models\Item;
use App\Models\Location;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CreateDummyPendingTransaction extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:create-dummy-pending-transaction {--count=1 : Jumlah transaksi yang akan dibuat}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membuat transaksi dummy dengan status pending untuk testing';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = $this->option('count');
        $this->info("Membuat {$count} transaksi dummy dengan status pending...");
        
        // Cek tipe transaksi
        $depositType = TransactionType::where(function($query) {
            $query->where('name', 'deposit')
                ->orWhere('name', 'depo')
                ->orWhere('code', 'DEPO');
        })->first();
        
        if (!$depositType) {
            $depositType = TransactionType::where('movement_type', 'IN')->first();
            
            if (!$depositType) {
                $depositType = TransactionType::create([
                    'name' => 'deposit',
                    'display_name' => 'Deposit',
                    'movement_type' => 'IN',
                    'description' => 'Incoming stock transaction',
                    'code' => 'DEPO',
                    'is_active' => true,
                ]);
                
                $this->info("Created new deposit transaction type with ID {$depositType->id}");
            }
        }
        
        $this->info("Using transaction type: {$depositType->name} (ID: {$depositType->id})");
        
        // Cek lokasi
        $locations = Location::where('is_active', true)->get();
        if ($locations->isEmpty()) {
            $this->error("No active locations found. Cannot create transactions.");
            return 1;
        }
        
        // Cek item
        $items = Item::all();
        if ($items->isEmpty()) {
            $this->error("No items found. Cannot create transactions.");
            return 1;
        }
        
        // Get user ID for creation
        $userId = DB::table('users')->value('id');
        if (!$userId) {
            $this->error("No users found. Cannot create transactions.");
            return 1;
        }
        
        // Membuat transaksi
        $created = 0;
        
        for ($i = 0; $i < $count; $i++) {
            DB::beginTransaction();
            
            try {
                // Generate reference number
                $prefix = 'TEST-DEP-';
                $timestamp = Carbon::now()->format('Ymd-His');
                $random = strtoupper(substr(md5(mt_rand()), 0, 6));
                $referenceNumber = $prefix . $timestamp . '-' . $random;
                
                // Pilih destination location
                $destination = $locations->random();
                
                // Buat transaksi
                $transaction = Transaction::create([
                    'reference_number' => $referenceNumber,
                    'transaction_type_id' => $depositType->id,
                    'destination_location_id' => $destination->id,
                    'status' => 'pending',
                    'transaction_date' => now(),
                    'notes' => "Nama: Dummy Testing\nKasus: Testing pending approval\nBB: Testing barang bukti",
                    'created_by' => $userId,
                ]);
                
                // Buat approval
                $approval = TransactionApproval::create([
                    'transaction_id' => $transaction->id,
                    'status' => 'pending',
                    'decision' => 'approved',
                ]);
                
                // Tambahkan 1-3 items random
                $itemCount = rand(1, 3);
                $selectedItems = $items->random($itemCount);
                
                foreach ($selectedItems as $item) {
                    $quantity = rand(1, 10);
                    
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'item_id' => $item->id,
                        'quantity' => $quantity,
                        'notes' => 'Dummy item for testing',
                    ]);
                }
                
                DB::commit();
                $created++;
                $this->info("Created transaction #{$transaction->id} with reference {$referenceNumber} and {$itemCount} items");
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("Failed to create transaction #{$i}: " . $e->getMessage());
            }
        }
        
        $this->info("Created {$created} pending transactions successfully");
        
        return 0;
    }
} 