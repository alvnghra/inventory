<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLevelHistory extends Model
{
    use HasFactory;

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($history) {
            // Prevent any deletion of stock level history
            throw new \Exception('Stock level history cannot be deleted from the system.');
            return false;
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'stock_level_id',
        'transaction_id',
        'quantity_before',
        'quantity_after',
        'notes',
        'created_by',
    ];

    /**
     * Get the stock level that owns this history record.
     */
    public function stockLevel()
    {
        return $this->belongsTo(StockLevel::class);
    }

    /**
     * Get the transaction that caused this history record.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the user who created this history record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
