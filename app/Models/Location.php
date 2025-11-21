<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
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
        'is_active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($location) {
            // Prevent any deletion of locations
            throw new \Exception('Locations cannot be deleted from the system.');
            return false;
        });

        static::updating(function ($location) {
            // Log location changes
            activity()
                ->performedOn($location)
                ->withProperties([
                    'old_name' => $location->getOriginal('name'),
                    'new_name' => $location->name,
                    'changed_by' => auth()->id()
                ])
                ->log('location_updated');
        });
    }

    /**
     * Get the items stored at this location.
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * Get the stock levels for this location.
     */
    public function stockLevels()
    {
        return $this->hasMany(StockLevel::class);
    }

    /**
     * Get the transactions for this location.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
