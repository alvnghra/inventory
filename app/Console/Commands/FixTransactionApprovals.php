<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Models\TransactionApproval;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FixTransactionApprovals extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fix-transaction-approvals {--fix : Actually fix the issues} {--admin_id= : Specific admin ID to use}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix transaction approvals for transactions that are approved but missing approval records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for approved transactions without approval records...');
        
        // Get approved transactions without approval records
        $transactions = Transaction::where('status', 'approved')
            ->whereDoesntHave('approval')
            ->get();
            
        $this->info('Found ' . $transactions->count() . ' approved transactions without approval records.');
        
        if ($transactions->count() == 0) {
            $this->info('Nothing to fix. Exiting.');
            return 0;
        }
        
        // Get admin user to use as approver
        $adminId = $this->option('admin_id');
        if (!$adminId) {
            $admin = User::where('role', 'admin')->first();
            if (!$admin) {
                $this->error('No admin user found! Please specify --admin_id');
                return 1;
            }
            $adminId = $admin->id;
            $this->info("Using admin user ID {$adminId} ({$admin->username}) as approver");
        } else {
            $admin = User::find($adminId);
            if (!$admin) {
                $this->error("Admin user with ID {$adminId} not found!");
                return 1;
            }
            $this->info("Using specified admin user ID {$adminId} ({$admin->username}) as approver");
        }
        
        if (!$this->option('fix')) {
            $this->warn('Dry run mode - no changes will be made. Run with --fix to apply changes.');
            foreach ($transactions as $transaction) {
                $this->line("Would fix transaction #{$transaction->id} ({$transaction->item->name})");
            }
            return 0;
        }
        
        $this->info('Fixing transaction approvals...');
        $fixed = 0;
        $errors = 0;
        
        foreach ($transactions as $transaction) {
            try {
                DB::beginTransaction();
                
                $this->line("Fixing transaction #{$transaction->id} ({$transaction->item->name})...");
                
                // Create approval record
                $approval = new TransactionApproval();
                $approval->transaction_id = $transaction->id;
                $approval->status = 'approved';
                $approval->approved_by = $adminId;
                $approval->approved_at = $transaction->transaction_date ?? now();
                $approval->admin_notes = 'Auto-created by fix command';
                $approval->save();
                
                DB::commit();
                
                $this->info("  Created approval record ID {$approval->id}");
                $fixed++;
                
            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("  Error fixing transaction #{$transaction->id}: " . $e->getMessage());
                Log::error("Error fixing transaction #{$transaction->id}", [
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                $errors++;
            }
        }
        
        $this->info("Fixed {$fixed} transactions. Errors: {$errors}");
        
        return $errors > 0 ? 1 : 0;
    }
} 