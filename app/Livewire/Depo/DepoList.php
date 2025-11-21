<?php

namespace App\Livewire\Depo;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use App\Models\TransactionType;
use App\Models\Item;
use App\Models\Location;
use Carbon\Carbon;

class DepoList extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    public $status = '';
    public $isStrike = false;
    public $perPage = 15;
    
    protected $queryString = [
        'search' => ['except' => ''],
        'status' => ['except' => ''],
        'isStrike' => ['except' => false],
    ];
    
    protected $listeners = [
        'depoDeleted' => '$refresh'
    ];
    
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingStatus()
    {
        $this->resetPage();
    }
    
    public function updatingIsStrike()
    {
        $this->resetPage();
    }
    
    public function setStatus($status)
    {
        $this->status = $status;
    }
    
    public function setStrike($isStrike)
    {
        $this->isStrike = $isStrike;
    }
    
    public function clearFilters()
    {
        $this->search = '';
        $this->status = '';
        $this->isStrike = false;
        $this->resetPage();
    }
    
    public function render()
    {
        // Get the transaction type ID for deposits
        $depoType = TransactionType::where('name', 'depo')
            ->orWhere('code', 'DEPO')
            ->first();
        
        if (!$depoType) {
            // Create the depo transaction type if it doesn't exist
            $depoType = TransactionType::create([
                'name' => 'depo',
                'display_name' => 'Deposit',
                'movement_type' => 'IN',
                'description' => 'Incoming transaction',
                'code' => 'DEPO',
                'is_active' => true,
            ]);
        }
        
        // Start with a base query
        $query = Transaction::with(['transactionType', 'sourceLocation', 'destinationLocation', 'createdBy', 'transactionItems.item'])
            ->where('transaction_type_id', $depoType->id);
        
        // Add search functionality
        if (!empty($this->search)) {
            $searchTerm = $this->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('reference_number', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('notes', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('notes', 'LIKE', "%Nama: {$searchTerm}%")
                  ->orWhereHas('createdBy', function($user) use ($searchTerm) {
                      $user->where('username', 'LIKE', "%{$searchTerm}%");
                  })
                  ->orWhereHas('transactionItems.item', function($item) use ($searchTerm) {
                      $item->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }
        
        // Add filters for status if needed
        if (!empty($this->status)) {
            $query->where('status', $this->status);
        }
        
        // Add filter for strike
        if ($this->isStrike) {
            $query->where('is_strike', true);
        }
        
        // Apply sorting
        $query->orderBy('transaction_date', 'desc')
              ->orderBy('created_at', 'desc');
        
        // Get paginated results
        $transactions = $query->paginate($this->perPage);
        
        return view('livewire.depo.depo-list', [
            'transactions' => $transactions
        ]);
    }
}
