<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$users = App\Models\User::all();

echo "=== Users in the database ===\n";
foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Username: " . ($user->username ?? 'NOT SET') . "\n";
    echo "Full Name: " . ($user->full_name ?? 'NOT SET') . "\n";
    echo "Role: " . ($user->role ?? 'NOT SET') . "\n";
    echo "--------------------------\n";
}

echo "\n=== Recent Transactions ===\n";
$transactions = App\Models\Transaction::with(['createdBy', 'approval.approver'])->latest()->take(3)->get();

foreach ($transactions as $transaction) {
    echo "Transaction ID: {$transaction->id}\n";
    echo "Type: {$transaction->type}\n";
    echo "Status: {$transaction->status}\n";
    echo "Created By: " . ($transaction->createdBy->username ?? 'Unknown') . "\n";
    
    if ($transaction->approval) {
        echo "Approval Status: {$transaction->approval->status}\n";
        if ($transaction->approval->approver) {
            echo "Approved By: " . ($transaction->approval->approver->username ?? 'Unknown') . "\n";
        } else {
            echo "Approved By: Not set\n";
        }
    } else {
        echo "No approval record\n";
    }
    echo "--------------------------\n";
} 