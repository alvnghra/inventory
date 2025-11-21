<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define admin access
        Gate::define('admin', function ($user) {
            return $user->hasRole(User::ROLE_ADMIN);
        });
        
        // Define superadmin access (highest level)
        Gate::define('superadmin', function ($user) {
            return $user->isSuperAdmin();
        });
        
        // Define admin-or-higher access
        Gate::define('admin-or-higher', function ($user) {
            return $user->hasAnyRole([User::ROLE_ADMIN, User::ROLE_SUPERADMIN]);
        });
    }
} 