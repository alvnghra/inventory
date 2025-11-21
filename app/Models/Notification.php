<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'message',
        'is_read',
        'type'
    ];

    /**
     * The table has no updated_at timestamp.
     */
    const UPDATED_AT = null;

    /**
     * Get the user that this notification is for.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
