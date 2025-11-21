<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionType extends Model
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
        'movement_type',
        'color_code',
        'icon',
        'requires_approval',
        'affects_stock',
        'is_system',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'requires_approval' => 'boolean',
        'affects_stock' => 'boolean',
        'is_system' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * Get all transactions of this type.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Scope a query to only include active transaction types.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include types that affect stock.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAffectsStock($query)
    {
        return $query->where('affects_stock', true);
    }

    /**
     * Check if this type requires approval.
     *
     * @return bool
     */
    public function requiresApproval()
    {
        return $this->requires_approval;
    }

    /**
     * Check if this type affects stock levels.
     *
     * @return bool
     */
    public function affectsStock()
    {
        return $this->affects_stock;
    }

    /**
     * Check if this is an IN movement type.
     *
     * @return bool
     */
    public function isIncomingType()
    {
        return $this->movement_type === 'IN';
    }

    /**
     * Check if this is an OUT movement type.
     *
     * @return bool
     */
    public function isOutgoingType()
    {
        return $this->movement_type === 'OUT';
    }

    /**
     * Check if this is a TRANSFER movement type.
     *
     * @return bool
     */
    public function isTransferType()
    {
        return $this->movement_type === 'TRANSFER';
    }

    /**
     * Check if this is an ADJUSTMENT movement type.
     *
     * @return bool
     */
    public function isAdjustmentType()
    {
        return $this->movement_type === 'ADJUSTMENT';
    }
} 