<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\TransactionType;
use Illuminate\Support\Facades\DB;

class CheckPendingTransactions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-pending-transactions';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check pending transactions in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking pending transactions...');
        
        // Cek jumlah transaksi pending
        $pendingCount = Transaction::where('status', 'pending')->count();
        $this->info("Found {$pendingCount} pending transactions");
        
        // Dapatkan data transaksi pending
        $pendingTransactions = Transaction::where('status', 'pending')
            ->with(['transactionType', 'sourceLocation', 'destinationLocation'])
            ->get();
            
        if ($pendingTransactions->isEmpty()) {
            $this->warn('No pending transactions found');
            
            // Cek jika ada data transaksi sama sekali
            $total = Transaction::count();
            $this->info("Total transactions in database: {$total}");
            
            if ($total > 0) {
                $statusCounts = Transaction::select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status')
                    ->toArray();
                    
                $this->info('Transaction counts by status:');
                foreach ($statusCounts as $status => $count) {
                    $this->line(" - {$status}: {$count}");
                }
            }
            
            return;
        }
            
        // Tampilkan data transaksi pending
        $this->info('Pending Transactions:');
        foreach ($pendingTransactions as $transaction) {
            $this->line("ID: {$transaction->id}");
            $this->line("Reference: {$transaction->reference_number}");
            $this->line("Type: " . ($transaction->transactionType->name ?? 'Unknown'));
            $this->line("Status: {$transaction->status}");
            $this->line("Source: " . ($transaction->sourceLocation->name ?? 'N/A'));
            $this->line("Destination: " . ($transaction->destinationLocation->name ?? 'N/A'));
            $this->line("Date: " . $transaction->transaction_date);
            $this->line("------------------------------------");
        }
        
        // Cek tipe transaksi
        $types = TransactionType::all();
        $this->info('Transaction Types:');
        foreach ($types as $type) {
            $this->line("{$type->id}: {$type->name} ({$type->code}) - {$type->movement_type}");
        }
    }
} 