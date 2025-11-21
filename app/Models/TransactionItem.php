<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionItem extends Model
{
    use HasFactory;

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($transactionItem) {
            // Prevent any deletion of transaction items
            throw new \Exception('Transaction items cannot be deleted from the system.');
            return false;
        });

        static::saving(function ($transactionItem) {
            // Calculate total value if quantity and unit_value are set
            if (isset($transactionItem->quantity) && isset($transactionItem->unit_value)) {
                $transactionItem->total_value = $transactionItem->quantity * $transactionItem->unit_value;
            }
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'transaction_id',
        'item_id',
        'quantity',
        'unit_value',
        'total_value',
        'lot_number',
        'expiration_date',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'unit_value' => 'decimal:2',
        'total_value' => 'decimal:2',
        'expiration_date' => 'date',
    ];

    /**
     * Get the transaction this item belongs to.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the item record.
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
