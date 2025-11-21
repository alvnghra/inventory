<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($transaction) {
            // Prevent any deletion of transactions
            throw new \Exception('Transactions cannot be deleted from the system.');
            return false;
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'reference_number',
        'transaction_type_id',
        'source_location_id',
        'destination_location_id',
        'status',
        'is_strike',
        'transaction_date',
        'expected_date',
        'completion_date',
        'notes',
        'internal_notes',
        'external_reference',
        'total_value',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'transaction_date' => 'datetime',
        'expected_date' => 'datetime',
        'completion_date' => 'datetime',
        'total_value' => 'decimal:2',
        'is_strike' => 'boolean',
    ];

    /**
     * The table has no traditional timestamps.
     */
    public $timestamps = false;

    /**
     * The name of the "created at" column.
     *
     * @var string
     */
    const CREATED_AT = 'transaction_date';

    /**
     * Get the transaction type associated with the transaction.
     */
    public function transactionType()
    {
        return $this->belongsTo(TransactionType::class);
    }

    /**
     * Get the source location associated with the transaction.
     */
    public function sourceLocation()
    {
        return $this->belongsTo(Location::class, 'source_location_id');
    }

    /**
     * Get the destination location associated with the transaction.
     */
    public function destinationLocation()
    {
        return $this->belongsTo(Location::class, 'destination_location_id');
    }

    /**
     * Get the user who created the transaction.
     */
    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated the transaction.
     */
    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the location associated with the transaction.
     * For deposits, this returns the destination location.
     * For withdrawals, this returns the source location.
     */
    public function location()
    {
        if ($this->isDeposit()) {
            return $this->destinationLocation();
        } elseif ($this->isWithdrawal()) {
            return $this->sourceLocation();
        }
        
        // For other transaction types, prefer destination location if available
        return $this->destination_location_id 
            ? $this->destinationLocation() 
            : $this->sourceLocation();
    }

    /**
     * Get the approvals associated with this transaction.
     */
    public function approvals()
    {
        return $this->hasMany(TransactionApproval::class);
    }

    /**
     * Get the single approval associated with this transaction.
     * This returns the most recent approval record.
     */
    public function approval()
    {
        return $this->hasOne(TransactionApproval::class)->latest('id');
    }

    /**
     * Get the latest approval for this transaction.
     * (Alias for approval() for backward compatibility)
     */
    public function latestApproval()
    {
        return $this->approval();
    }

    /**
     * Get the transaction items for this transaction.
     */
    public function transactionItems()
    {
        return $this->hasMany(TransactionItem::class);
    }

    /**
     * Get the attachments for this transaction.
     */
    public function attachments()
    {
        return $this->hasMany(TransactionAttachment::class);
    }

    /**
     * Get all items through transaction items.
     */
    public function items()
    {
        return $this->hasManyThrough(Item::class, TransactionItem::class, 'transaction_id', 'id', 'id', 'item_id');
    }

    /**
     * Get the primary item associated with this transaction (legacy support).
     * This will return the first item from transactionItems for backward compatibility.
     */
    public function item()
    {
        // Use a hasOneThrough relationship to get the first item
        return $this->hasOneThrough(
            Item::class,
            TransactionItem::class,
            'transaction_id', // Foreign key on TransactionItem
            'id', // Foreign key on Item
            'id', // Local key on Transaction
            'item_id' // Local key on TransactionItem
        );
    }

    /**
     * Scope a query to only include incoming transactions (stock additions).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIncoming($query)
    {
        return $query->whereHas('transactionType', function($q) {
            $q->where('movement_type', 'IN');
        });
    }

    /**
     * Scope a query to only include outgoing transactions (stock removals).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOutgoing($query)
    {
        return $query->whereHas('transactionType', function($q) {
            $q->where('movement_type', 'OUT');
        });
    }

    /**
     * Check if this is a deposit transaction
     * 
     * @return bool
     */
    public function isDeposit()
    {
        return $this->transactionType && $this->transactionType->movement_type === 'IN';
    }

    /**
     * Check if this is a withdrawal transaction
     * 
     * @return bool
     */
    public function isWithdrawal()
    {
        return $this->transactionType && $this->transactionType->movement_type === 'OUT';
    }

    /**
     * Check if this is a transfer transaction
     * 
     * @return bool
     */
    public function isTransfer()
    {
        return $this->transactionType && $this->transactionType->movement_type === 'TRANSFER';
    }

    /**
     * Check if this is an adjustment transaction
     * 
     * @return bool
     */
    public function isAdjustment()
    {
        return $this->transactionType && $this->transactionType->movement_type === 'ADJUSTMENT';
    }

    /**
     * Get proper transaction type label
     * 
     * @return string
     */
    public function getTypeLabel()
    {
        if (!$this->transactionType) {
            return 'Unknown';
        }
        
        return match($this->transactionType->name) {
            'depo' => 'Masuk',
            'withdraw' => 'Keluar',
            default => $this->transactionType->name
        };
    }

    /**
     * Get proper transaction type badge class
     * 
     * @return string
     */
    public function getTypeBadgeClass()
    {
        if (!$this->transactionType) {
            return 'bg-secondary';
        }
        
        // Check for custom color first
        if ($this->transactionType->color_code) {
            return 'bg-custom';
        }
        
        // Specific handling for common transaction types
        if ($this->transactionType->name == 'depo') {
            return 'bg-primary';
        }
        
        if ($this->transactionType->name == 'withdraw') {
            return 'bg-warning text-dark';
        }
        
        // Fallback to movement type
        return match($this->transactionType->movement_type) {
            'IN' => 'bg-primary',
            'OUT' => 'bg-warning text-dark',
            'TRANSFER' => 'bg-info',
            'ADJUSTMENT' => 'bg-secondary',
            default => 'bg-secondary'
        };
    }

    /**
     * Get status label
     * 
     * @return string
     */
    public function getStatusLabel()
    {
        return match($this->status) {
            'draft' => 'Draft',
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'cancelled' => 'Dibatalkan',
            'completed' => 'Selesai',
            default => 'Unknown Status'
        };
    }
    
    /**
     * Get status badge class
     * 
     * @return string
     */
    public function getStatusBadgeClass()
    {
        return match($this->status) {
            'draft' => 'bg-secondary',
            'pending' => 'bg-info',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            'cancelled' => 'bg-dark',
            'completed' => 'bg-primary',
            default => 'bg-secondary'
        };
    }

    /**
     * Get total quantity of items in this transaction
     * 
     * @return int
     */
    public function getTotalQuantity()
    {
        return $this->transactionItems->sum('quantity');
    }
}
