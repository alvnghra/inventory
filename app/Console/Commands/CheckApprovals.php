<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TransactionApproval;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class CheckApprovals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-approvals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check approval data in the database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking approvals...');
        
        // Cek jumlah approval
        $totalApprovals = TransactionApproval::count();
        $this->info("Found {$totalApprovals} total approvals");
        
        if ($totalApprovals === 0) {
            $this->warn("No approval records found in database");
            return;
        }
        
        // Cek status approval
        $approvalsByStatus = TransactionApproval::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
            
        $this->info('Approvals by status:');
        foreach ($approvalsByStatus as $status => $count) {
            $this->line(" - {$status}: {$count}");
        }
        
        // Cek jumlah approval yang pending
        $pendingApprovals = TransactionApproval::where('status', 'pending')->get();
        $this->info("Found " . $pendingApprovals->count() . " pending approvals");
        
        if ($pendingApprovals->isNotEmpty()) {
            $this->info('Pending Approvals:');
            foreach ($pendingApprovals as $approval) {
                $this->line("ID: {$approval->id}, Transaction ID: {$approval->transaction_id}");
                
                // Check if the transaction exists
                $transaction = Transaction::find($approval->transaction_id);
                if ($transaction) {
                    $this->line(" - Transaction Ref: {$transaction->reference_number}");
                    $this->line(" - Transaction Status: {$transaction->status}");
                    $this->line(" - Type: " . optional($transaction->transactionType)->name);
                } else {
                    $this->warn(" - Transaction not found!");
                }
                
                $this->line("------------------------------------");
            }
        }
        
        // Cek transaksi yang pending tapi tidak memiliki approval record
        $pendingTransactions = Transaction::where('status', 'pending')
            ->doesntHave('approval')
            ->get();
            
        $this->info("Found " . $pendingTransactions->count() . " pending transactions without approval records");
        
        if ($pendingTransactions->isNotEmpty()) {
            $this->info('Pending Transactions without Approvals:');
            foreach ($pendingTransactions as $transaction) {
                $this->line("ID: {$transaction->id}, Ref: {$transaction->reference_number}");
                $this->line(" - Type: " . optional($transaction->transactionType)->name);
                $this->line(" - Date: {$transaction->transaction_date}");
                $this->line("------------------------------------");
            }
            
            if ($this->confirm('Do you want to create approval records for these transactions?')) {
                foreach ($pendingTransactions as $transaction) {
                    TransactionApproval::create([
                        'transaction_id' => $transaction->id,
                        'status' => 'pending',
                        'decision' => 'pending',
                    ]);
                    
                    $this->info("Created approval record for transaction {$transaction->id}");
                }
            }
        }
        
        // Cek inconsistency antara status transaksi dan approval
        $inconsistentRecords = DB::table('transactions')
            ->join('transaction_approvals', 'transactions.id', '=', 'transaction_approvals.transaction_id')
            ->whereColumn('transactions.status', '!=', 'transaction_approvals.status')
            ->select('transactions.id', 'transactions.status as transaction_status', 'transaction_approvals.status as approval_status')
            ->get();
            
        $this->info("Found " . $inconsistentRecords->count() . " transactions with inconsistent approval status");
        
        if ($inconsistentRecords->isNotEmpty()) {
            $this->info('Inconsistent Status Records:');
            foreach ($inconsistentRecords as $record) {
                $this->line("Transaction ID: {$record->id}");
                $this->line(" - Transaction Status: {$record->transaction_status}");
                $this->line(" - Approval Status: {$record->approval_status}");
                $this->line("------------------------------------");
            }
            
            if ($this->confirm('Do you want to fix inconsistent records?')) {
                foreach ($inconsistentRecords as $record) {
                    $transaction = Transaction::find($record->id);
                    if (!$transaction) continue;
                    
                    $approval = $transaction->approval;
                    if (!$approval) continue;
                    
                    // Update approval status to match transaction
                    $approval->status = $transaction->status;
                    $approval->save();
                    
                    $this->info("Fixed status for transaction {$transaction->id}");
                }
            }
        }
    }
} 