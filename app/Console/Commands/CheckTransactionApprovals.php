<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\User;

class CheckTransactionApprovals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-transaction-approvals';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check transaction approvals for missing approver references';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking transaction approvals...');
        
        // Get approved transactions
        $approvedTransactions = Transaction::where('status', 'approved')
            ->with(['approval', 'approval.approver'])
            ->get();
            
        $this->info('Found ' . $approvedTransactions->count() . ' approved transactions.');
        
        $hasIssues = false;
        $issueCount = 0;
        
        foreach ($approvedTransactions as $transaction) {
            $this->line('----------------');
            $this->line("Transaction #{$transaction->id} ({$transaction->item->name}):");
            $this->line("Status: {$transaction->status}");
            
            if (!$transaction->approval) {
                $this->error("- Missing approval record");
                $hasIssues = true;
                $issueCount++;
                continue;
            }
            
            $this->line("Approval Record ID: {$transaction->approval->id}");
            $this->line("Approval Status: {$transaction->approval->status}");
            $this->line("Approved By ID: " . ($transaction->approval->approved_by ?? 'NULL'));
            
            if (!$transaction->approval->approved_by) {
                $this->error("- Missing approved_by value");
                $hasIssues = true;
                $issueCount++;
            }
            
            if (!$transaction->approval->approver) {
                $this->error("- Missing approver relation");
                $hasIssues = true;
                $issueCount++;
                
                // Check if user exists with ID matching approved_by
                if ($transaction->approval->approved_by) {
                    $user = User::find($transaction->approval->approved_by);
                    if ($user) {
                        $this->info("  User with ID {$transaction->approval->approved_by} exists: {$user->username}");
                    } else {
                        $this->error("  User with ID {$transaction->approval->approved_by} does not exist!");
                    }
                }
            } else {
                $this->info("Approver: {$transaction->approval->approver->username}");
            }
        }
        
        if ($hasIssues) {
            $this->error("Found {$issueCount} issues with transaction approvals.");
        } else {
            $this->info('All transaction approvals are valid.');
        }
    }
}
