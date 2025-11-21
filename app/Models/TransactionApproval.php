<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionApproval extends Model
{
    use HasFactory;

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($approval) {
            // Prevent any deletion of transaction approvals
            throw new \Exception('Transaction approvals cannot be deleted from the system.');
            return false;
        });
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'transaction_id',
        'status',
        'approved_by',
        'approved_at',
        'admin_notes',
        'decision',
        'notes',
        'decision_date',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'decision_date' => 'datetime',
    ];

    /**
     * Get the transaction this approval belongs to.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the user who approved/rejected this transaction.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Check if this approval is an approval decision.
     *
     * @return bool
     */
    public function isApproved()
    {
        return $this->decision === 'approved';
    }

    /**
     * Check if this approval is a rejection decision.
     *
     * @return bool
     */
    public function isRejected()
    {
        return $this->decision === 'rejected';
    }

    /**
     * Get status label
     * 
     * @return string
     */
    public function getStatusLabel()
    {
        return match($this->decision) {
            'pending' => 'Menunggu Persetujuan',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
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
        return match($this->decision) {
            'pending' => 'bg-info',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary'
        };
    }
}
