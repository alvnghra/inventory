<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Transaction;
use App\Models\User;
use App\Models\StockLevel;
use App\Models\Location;
use App\Models\TransactionType;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Activity;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard dengan berbagai data statistik
     */
    public function index()
    {
        // Get total items count
        $totalItems = Item::count();
        
        // Calculate pending approvals count
        $pendingCount = Transaction::where('status', 'pending')->count();
        
        // Calculate total transactions today
        $todayTransactions = Transaction::whereDate('transaction_date', Carbon::today())
            ->where(function($query) {
                $query->where('status', 'approved')
                      ->orWhere('status', 'pending')
                      ->orWhere('status', 'draft');
            })
            ->count();
        
        // Get total users count
        $totalUsers = User::count();
        
        // Get recent transactions
        $recentTransactions = Transaction::with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Get recently approved transactions
        $recentApprovals = Transaction::with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'updatedBy', 'transactionItems.item'])
            ->where('status', 'approved')
            ->orderBy('updated_at', 'desc')
            ->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        // For admin users, get pending approvals list
        $pendingApprovals = collect();
        $pendingApprovalsCount = 0;
        
        if (Auth::user()->hasAnyRole([User::ROLE_ADMIN, User::ROLE_SUPERADMIN])) {
            $pendingApprovals = Transaction::with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
                ->where('status', 'pending')
                ->orderBy('transaction_date', 'desc')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            $pendingApprovalsCount = $pendingCount;
        }
        
        return view('dashboard', compact(
            'totalItems',
            'pendingCount',
            'todayTransactions',
            'totalUsers',
            'recentTransactions',
            'recentApprovals',
            'pendingApprovals',
            'pendingApprovalsCount'
        ));
    }
}
