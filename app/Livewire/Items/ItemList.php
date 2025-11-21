<?php

namespace App\Livewire\Items;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Item;
use App\Models\Location;
use App\Models\StockLevel;

class ItemList extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $search = '';
    public $filter = '';
    public $perPage = 10;
    
    // Listen for events
    protected $listeners = ['itemDeleted' => '$refresh'];

    // Reset pagination when these properties change
    public function updatingSearch()
    {
        $this->resetPage();
    }
    
    public function updatingFilter()
    {
        $this->resetPage();
    }
    
    public function render()
    {
        // Start building the query
        $itemsQuery = Item::query();
        
        // Search functionality
        if (!empty($this->search)) {
            $itemsQuery->where(function($query) {
                $query->where('name', 'LIKE', "%{$this->search}%")
                      ->orWhere('description', 'LIKE', "%{$this->search}%")
                      ->orWhere('code', 'LIKE', "%{$this->search}%");
            });
        }
        
        // Apply filters
        if (!empty($this->filter)) {
            switch ($this->filter) {
                case 'low_stock':
                    // Items with at least one location having stock below min_stock
                    $itemsQuery->whereHas('stockLevels', function($query) {
                        $query->whereRaw('stock_levels.quantity <= items.min_stock');
                    });
                    break;
                case 'active':
                    // Items that have stock in at least one location
                    $itemsQuery->whereHas('stockLevels', function($query) {
                        $query->where('quantity', '>', 0);
                    });
                    break;
            }
        }
        
        // Get items with pagination
        $items = $itemsQuery->paginate($this->perPage);
        
        // Get all locations
        $locations = Location::where('is_active', true)->get();
        
        // Get stock levels for all items
        $stockLevels = StockLevel::with('location')
            ->select('item_id', 'location_id', 'quantity')
            ->get()
            ->groupBy('item_id');
        
        return view('livewire.items.item-list', [
            'items' => $items,
            'locations' => $locations,
            'stockLevels' => $stockLevels
        ]);
    }
    
    // Filter actions
    public function setFilter($filterName)
    {
        $this->filter = $filterName;
    }
    
    public function clearFilters()
    {
        $this->filter = '';
        $this->search = '';
        $this->resetPage();
    }
    
    // Additional actions can be added here (like delete, etc.)
}
