<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'activity',
        'ip_address',
        'user_agent',
    ];

    /**
     * Get the user that owns this activity log.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Create a new activity log for the authenticated user.
     *
     * @param string $activity
     * @return ActivityLog
     */
    public static function log($activity)
    {
        $request = request();
        
        return self::create([
            'user_id' => auth()->id(),
            'activity' => $activity,
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
        ]);
    }
}
