<?php

namespace App\Livewire\Withdraw;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\Item;
use App\Models\Location;

class WithdrawList extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    public $status = '';
    public $perPage = 15;
    
    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
    ];
    
    protected $listeners = [
        'withdrawDeleted' => '$refresh'
    ];
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingStatus()
    {
        $this->resetPage();
    }
    
    public function setStatus($status)
    {
        $this->status = $status;
    }
    
    public function clearFilters()
    {
        $this->search = '';
        $this->status = '';
        $this->resetPage();
    }
    
    public function render()
    {
        // Get the transaction type ID for withdrawals
        $withdrawType = TransactionType::where('name', 'withdraw')
            ->orWhere('code', 'WDRW')
            ->first();
        
        if (!$withdrawType) {
            // Create the withdraw transaction type if it doesn't exist
            $withdrawType = TransactionType::create([
                'name' => 'withdraw',
                'display_name' => 'Withdrawal',
                'movement_type' => 'OUT',
                'description' => 'Outgoing transaction',
                'code' => 'WDRW',
                'is_active' => true,
            ]);
        }
        
        // Start with a base query
        $query = Transaction::with([
                'transactionItems.item', 
                'sourceLocation', 
                'destinationLocation', 
                'createdBy'
            ])
            ->where('transaction_type_id', $withdrawType->id);
        
        // Add search functionality
        if (!empty($this->search)) {
            $searchTerm = $this->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('reference_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('notes', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('createdBy', function($user) use ($searchTerm) {
                      $user->where('username', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('transactionItems.item', function($item) use ($searchTerm) {
                      $item->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }
        
        // Add filter by status
        if (!empty($this->status)) {
            $query->where('status', $this->status);
        }
        
        // Apply sorting
        $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc');
        
        // Get paginated results
        $transactions = $query->paginate($this->perPage);
        
        return view('livewire.withdraw.withdraw-list', [
            'transactions' => $transactions
        ]);
    }
}
