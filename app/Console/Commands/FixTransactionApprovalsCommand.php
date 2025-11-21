<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use Illuminate\Support\Facades\DB;

class FixTransactionApprovalsCommand extends Command
{
    protected $signature = 'fix:transaction-approvals {--dry-run : Don\'t actually make changes}';
    protected $description = 'Fix transactions without approval records or with status "draft"';

    public function handle()
    {
        $this->info('Fixing Transaction Approvals');
        $this->newLine();
        
        $dryRun = $this->option('dry-run');
        if ($dryRun) {
            $this->warn('DRY RUN: No changes will be made to the database');
        }
        
        // Fix transactions without approval records
        $transactionsWithoutApproval = Transaction::whereDoesntHave('approval')->get();
        $this->info("Found {$transactionsWithoutApproval->count()} transactions without approval records");
        
        if ($transactionsWithoutApproval->count() > 0) {
            $this->newLine();
            $this->info("Creating approval records for transactions without approval...");
            
            $updated = 0;
            foreach ($transactionsWithoutApproval as $transaction) {
                $this->info("Processing transaction #{$transaction->id} ({$transaction->reference_number})...");
                
                // Determine if the transaction should be approved based on status
                $shouldApprove = in_array($transaction->status, ['approved']);
                
                // Fix transaction status if it's draft
                if ($transaction->status === 'draft') {
                    $this->info("  - Changing status from 'draft' to 'pending'");
                    if (!$dryRun) {
                        $transaction->status = 'pending';
                        $transaction->save();
                    }
                }
                
                // For decision field, we can only use 'approved' or 'rejected'
                // If pending, default to approved but set status to pending
                $decision = $shouldApprove ? 'approved' : 'approved'; // Always 'approved' for the decision field
                $status = $shouldApprove ? 'approved' : 'pending';    // But status can be 'pending'
                
                $this->info("  - Creating {$status} approval record with decision: {$decision}");
                
                if (!$dryRun) {
                    try {
                        $approvalData = [
                            'status' => $status,
                            'decision' => $decision,
                        ];
                        
                        // If approved, add extra fields
                        if ($shouldApprove) {
                            $approvalTime = $transaction->updated_at ?? now();
                            $approvalData['approved_by'] = $transaction->created_by;
                            $approvalData['approved_at'] = $approvalTime;
                            $approvalData['decision_date'] = $approvalTime;
                            $approvalData['admin_notes'] = 'Auto-approved by system';
                        }
                        
                        $approval = $transaction->approval()->create($approvalData);
                        $this->info("  - Created approval record #{$approval->id}");
                        $updated++;
                    } catch (\Exception $e) {
                        $this->error("  - Failed to create approval record: " . $e->getMessage());
                    }
                }
            }
            
            $this->newLine();
            if ($dryRun) {
                $this->info("Would have fixed {$transactionsWithoutApproval->count()} transactions (dry run)");
            } else {
                $this->info("Fixed {$updated} transactions");
            }
        }
        
        return 0;
    }
} 