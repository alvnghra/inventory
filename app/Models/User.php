<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * User role constants
     */
    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_ADMIN = 'admin';  
    public const ROLE_STAFF = 'staff';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'username',
        'email',
        'full_name',
        'role_id',
        'is_active',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'last_login' => 'datetime',
    ];

    /**
     * Get the role that owns the user.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * Get the transactions performed by this user.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the notifications for this user.
     */
    public function systemNotifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Check if the user has a specific role by name.
     * Works even if the role relationship is not loaded.
     */
    public function hasRole($roleName)
    {
        // Check if the role relation is already loaded
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->name === $roleName;
        }
        
        // Query the role directly from the database
        $role = DB::table('roles')
            ->where('id', $this->role_id)
            ->where('name', $roleName)
            ->first();
            
        return $role !== null;
    }

    /**
     * Check if the user has any of the given roles by name.
     * Works even if the role relationship is not loaded.
     */
    public function hasAnyRole($roleNames)
    {
        // Check if the role relation is already loaded
        if ($this->relationLoaded('role') && $this->role) {
            return in_array($this->role->name, (array) $roleNames);
        }
        
        // Query the role directly from the database
        $role = DB::table('roles')
            ->where('id', $this->role_id)
            ->whereIn('name', (array) $roleNames)
            ->first();
            
        return $role !== null;
    }
    
    /**
     * Check if the user is a superadmin.
     * Works even if the role relationship is not loaded.
     */
    public function isSuperAdmin()
    {
        return $this->hasRole(self::ROLE_SUPERADMIN);
    }
    
    /**
     * Get the user's role name directly.
     * This is a convenience method for templates and policies.
     */
    public function getRoleNameAttribute()
    {
        if ($this->relationLoaded('role') && $this->role) {
            return $this->role->name;
        }
        
        $role = DB::table('roles')->where('id', $this->role_id)->first();
        return $role ? $role->name : null;
    }
}
