<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DebugApprovalsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'debug:approvals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Debug transactions and approvals';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Get overall counts
        $totalTransactions = Transaction::count();
        $pendingCount = Transaction::where('status', 'pending')->count();
        $approvedCount = Transaction::where('status', 'approved')->count();
        $rejectedCount = Transaction::where('status', 'rejected')->count();
        $otherCount = $totalTransactions - $pendingCount - $approvedCount - $rejectedCount;

        $this->info("Transaction Status Summary:");
        $this->info("-------------------------");
        $this->line("Total Transactions: {$totalTransactions}");
        $this->line("Pending: {$pendingCount}");
        $this->line("Approved: {$approvedCount}");
        $this->line("Rejected: {$rejectedCount}");
        $this->line("Other Status: {$otherCount}");
        $this->newLine();

        // Check for transactions without approval records
        $transactionsWithoutApproval = Transaction::whereDoesntHave('approval')->count();
        if ($transactionsWithoutApproval > 0) {
            $this->warn("Warning: {$transactionsWithoutApproval} transactions do not have approval records.");
        } else {
            $this->info("All transactions have approval records. ✓");
        }
        $this->newLine();

        // Get approval status counts
        $pendingApprovals = DB::table('transaction_approvals')->where('status', 'pending')->count();
        $approvedApprovals = DB::table('transaction_approvals')->where('status', 'approved')->count();
        $rejectedApprovals = DB::table('transaction_approvals')->where('status', 'rejected')->count();

        $this->info("Approval Status Summary:");
        $this->info("-------------------------");
        $this->line("Pending Approvals: {$pendingApprovals}");
        $this->line("Approved Approvals: {$approvedApprovals}");
        $this->line("Rejected Approvals: {$rejectedApprovals}");
        $this->newLine();

        // Get recent transactions with all details
        $this->info("Recent Transactions (20 most recent):");
        $this->info("----------------------------------");

        $transactions = Transaction::with('approval', 'createdBy', 'transactionType', 'transactionItems.item', 'sourceLocation', 'destinationLocation')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        if ($transactions->isEmpty()) {
            $this->warn("No transactions found.");
            return 0;
        }

        $rows = [];
        foreach ($transactions as $transaction) {
            // Format created_at safely
            $createdAt = $transaction->created_at 
                ? $transaction->created_at->format('Y-m-d H:i:s') 
                : 'Unknown';
                
            // Format transaction_date safely
            $transactionDate = $transaction->transaction_date 
                ? $transaction->transaction_date->format('Y-m-d H:i:s') 
                : 'Unknown';
                
            // Get item counts and names
            $itemCount = $transaction->transactionItems->count();
            $itemNames = $transaction->transactionItems->map(function($item) {
                return $item->item->name . ' (x' . $item->quantity . ')';
            })->implode(', ');
            
            // Trim item names if too long
            if (strlen($itemNames) > 40) {
                $itemNames = substr($itemNames, 0, 37) . '...';
            }
            
            $rows[] = [
                'ID' => $transaction->id,
                'Reference' => $transaction->reference_number,
                'Type' => $transaction->transactionType->name ?? 'Unknown',
                'Status' => $transaction->status,
                'Approval Status' => $transaction->approval->status ?? 'No Approval',
                'Approval Decision' => $transaction->approval->decision ?? 'No Decision',
                'Items' => $itemCount . ' items: ' . $itemNames,
                'Created By' => $transaction->createdBy->name ?? 'Unknown',
                'Created At' => $createdAt,
                'Transaction Date' => $transactionDate,
            ];
        }

        $this->table(
            ['ID', 'Reference', 'Type', 'Status', 'Approval Status', 'Approval Decision', 'Items', 'Created By', 'Created At', 'Transaction Date'],
            $rows
        );

        return 0;
    }
}
