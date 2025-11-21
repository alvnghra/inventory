<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class StaffPermissions
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only apply these restrictions to staff users
        if (Auth::check() && Auth::user()->hasRole(User::ROLE_STAFF)) {
            // Block access to certain routes for staff users
            $blockedRoutes = [
                'users.*',
                'roles.*',
                'activity.logs',
                'system.settings',
                'system.settings.update',
                'locations.*',
                'items.create',
                'items.store',
                'items.edit',
                'items.update',
                'items.destroy',
                'transactions.index',
                'transactions.create',
                'transactions.report',
                'approvals.*',
            ];
            
            // Check if the current route matches any blocked route pattern
            foreach ($blockedRoutes as $route) {
                if ($request->routeIs($route)) {
                    if ($request->ajax() || $request->wantsJson()) {
                        return response()->json(['error' => 'Unauthorized access'], 403);
                    }
                    
                    return redirect()->route('dashboard')
                        ->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut');
                }
            }
        }
        
        return $next($request);
    }
} 