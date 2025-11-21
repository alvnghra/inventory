<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
        
        // Register a macro for the query builder to sort timestamps in descending order by default
        // This ensures all timestamp fields are sorted newest to oldest unless explicitly overridden
        \Illuminate\Database\Query\Builder::macro('orderByTimestamp', function ($column = 'created_at') {
            return $this->orderBy($column, 'desc');
        });
        
        // Add a macro for Eloquent builder as well
        \Illuminate\Database\Eloquent\Builder::macro('orderByTimestamp', function ($column = 'created_at') {
            return $this->orderBy($column, 'desc');
        });
        
        // Use Bootstrap 5 for pagination
        Paginator::useBootstrapFive();
        
        // Or alternatively, use a simple pagination without SVG icons
        // Paginator::defaultView('pagination.simple-bootstrap-5');
    }
}
