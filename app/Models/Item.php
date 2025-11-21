<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Transaction;
use Illuminate\Support\Facades\Activity;

class Item extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'description',
        'min_stock'
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($item) {
            // Prevent any deletion of items
            throw new \Exception('Items cannot be deleted from the system.');
            return false;
        });

        static::updating(function ($item) {
            // Log item changes
            activity()
                ->performedOn($item)
                ->withProperties([
                    'old_name' => $item->getOriginal('name'),
                    'new_name' => $item->name,
                    'changed_by' => auth()->id()
                ])
                ->log('item_updated');
        });
    }

    /**
     * Get the locations for this item through stock levels.
     */
    public function locations()
    {
        return $this->belongsToMany(Location::class, 'stock_levels', 'item_id', 'location_id');
    }

    /**
     * Get the stock levels for the item.
     */
    public function stockLevels()
    {
        return $this->hasMany(StockLevel::class);
    }

    /**
     * Get the transactions for the item through transaction items.
     */
    public function transactions()
    {
        return $this->hasManyThrough(
            Transaction::class,
            TransactionItem::class,
            'item_id', // Foreign key on transaction_items table
            'id', // Foreign key on transactions table
            'id', // Local key on items table
            'transaction_id' // Local key on transaction_items table
        );
    }

    /**
     * Get transaction items for this item.
     */
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Get stock quantity for this item, optionally filtered by location.
     * 
     * @param int|null $locationId
     * @return int
     */
    public function getStockQuantity($locationId = null)
    {
        // First, check in the stock_levels table
        $stockLevelQuery = $this->stockLevels();
        
        if ($locationId) {
            $stockLevelQuery->where('location_id', $locationId);
        }
        
        $stockLevel = $stockLevelQuery->first();
        
        // Only calculate from transactions if no stock level record exists
        if (!$stockLevel) {
            // Get deposit transaction type
            $depoType = TransactionType::where('name', 'depo')->first();
            $depoTypeId = $depoType ? $depoType->id : null;
            
            // Get withdraw transaction type
            $withdrawType = TransactionType::where('name', 'withdraw')->first();
            $withdrawTypeId = $withdrawType ? $withdrawType->id : null;
            
            // Get the sum of all deposit transactions through transaction_items
            $depositTotal = 0;
            if ($depoTypeId) {
                $depositTransactions = Transaction::where('transaction_type_id', $depoTypeId)
                    ->when($locationId, function($query) use ($locationId) {
                        return $query->where('destination_location_id', $locationId);
                    })
                    ->whereHas('transactionItems', function($query) {
                        $query->where('item_id', $this->id);
                    })
                    ->with('transactionItems')
                    ->get();
                
                foreach ($depositTransactions as $transaction) {
                    $transactionItem = $transaction->transactionItems
                        ->where('item_id', $this->id)
                        ->first();
                    
                    if ($transactionItem) {
                        $depositTotal += $transactionItem->quantity;
                    }
                }
            }
            
            // Get the sum of all withdraw transactions through transaction_items
            $withdrawTotal = 0;
            if ($withdrawTypeId) {
                $withdrawTransactions = Transaction::where('transaction_type_id', $withdrawTypeId)
                    ->when($locationId, function($query) use ($locationId) {
                        return $query->where('source_location_id', $locationId);
                    })
                    ->whereHas('transactionItems', function($query) {
                        $query->where('item_id', $this->id);
                    })
                    ->with('transactionItems')
                    ->get();
                
                foreach ($withdrawTransactions as $transaction) {
                    $transactionItem = $transaction->transactionItems
                        ->where('item_id', $this->id)
                        ->first();
                    
                    if ($transactionItem) {
                        $withdrawTotal += $transactionItem->quantity;
                    }
                }
            }
            
            return $depositTotal - $withdrawTotal;
        }
        
        return $stockLevel ? $stockLevel->quantity : 0;
    }
    
    /**
     * Get stock levels across all locations.
     * 
     * @return array
     */
    public function getStockLevelsFormatted()
    {
        $stockLevels = DB::table('stock_levels')
            ->join('locations', 'locations.id', '=', 'stock_levels.location_id')
            ->where('stock_levels.item_id', $this->id)
            ->select('locations.name as location_name', 'stock_levels.quantity')
            ->get();
        
        $result = [];
        foreach ($stockLevels as $level) {
            $result[] = $level->location_name . ': ' . $level->quantity;
        }
        
        return implode(', ', $result);
    }
    
    /**
     * Get total stock across all locations.
     * 
     * @return int
     */
    public function getTotalStock()
    {
        return $this->stockLevels()->sum('quantity');
    }

    /**
     * Generate a unique reference number for this item based on transaction type and location.
     * Format: [ITEM_CODE] [LOCATION_PREFIX][TRANSACTION_PREFIX][SEQUENTIAL_NUMBER]
     * Example for federal deposit: KCB 110001
     * Example for federal withdrawal: KCB 120001
     * Example for kanpol deposit: KCB 210001
     * Example for kanpol withdrawal: KCB 220001
     * 
     * @param string $transactionType 'depo' or 'withdraw'
     * @param int $locationId The ID of the location
     * @return string
     */
    public function generateReferenceNumber($transactionType = 'depo', $locationId = null)
    {
        // Use the stored code if available, otherwise generate from name
        $code = $this->code;
        
        if (empty($code)) {
            $nameParts = explode(' ', strtoupper($this->name));
            
            if (count($nameParts) > 1) {
                // Multiple words, use first letter of each word (up to 3)
                foreach (array_slice($nameParts, 0, 3) as $part) {
                    $code .= substr($part, 0, 1);
                }
            } else {
                // Single word, use first 3 letters
                $code = substr(strtoupper($this->name), 0, 3);
            }
            
            // Fallback if code is still empty
            if (empty($code)) {
                $code = 'ITM';
            }
        }
        
        // Get location prefix (1 for federal, 2 for kanpol)
        $locationPrefix = '1'; // Default to federal
        if ($locationId) {
            $location = Location::find($locationId);
            if ($location) {
                // Case-insensitive check for both 'kanpol' and 'kanpus'
                $locationName = strtolower($location->name);
                if ($locationName === 'kanpol' || $locationName === 'kanpus') {
                    $locationPrefix = '2';
                }
            }
        }
        
        // Determine the transaction type prefix (1 for deposit, 2 for withdrawal)
        $transactionPrefix = ($transactionType == 'withdraw') ? '2' : '1';
        
        // Combine location and transaction prefixes
        $prefix = $locationPrefix . $transactionPrefix;
        
        // Get the latest reference number for this item code and combined prefix using join
        $latestRef = DB::table('transactions')
            ->join('transaction_items', 'transactions.id', '=', 'transaction_items.transaction_id')
            ->where('transaction_items.item_id', $this->id)
            ->where('transactions.reference_number', 'LIKE', $code . ' ' . $prefix . '%')
            ->orderBy('transactions.id', 'desc')
            ->value('transactions.reference_number');
        
        $nextNumber = 1;
        
        if ($latestRef) {
            // Extract the numeric part after the prefix and increment
            $numericPart = substr($latestRef, strlen($code) + 3); // +3 for space and prefix
            if (is_numeric($numericPart)) {
                $nextNumber = (int) $numericPart + 1;
            }
        }
        
        // Format with leading zeros to ensure 4 digits
        return $code . ' ' . $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}
