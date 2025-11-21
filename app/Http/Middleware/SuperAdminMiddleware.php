<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next): mixed
    {
        if (!Auth::check() || !Auth::user()->isSuperAdmin()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Tidak memiliki hak akses Super Admin'], 403);
            }
            
            // Log the role info for debugging
            \Log::info('SuperAdmin access denied', [
                'user_id' => Auth::id(), 
                'role_id' => Auth::user()->role_id ?? 'No role ID',
                'has_superadmin_role' => Auth::user()->isSuperAdmin(),
            ]);
            
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki hak akses Super Admin ke halaman tersebut');
        }
        
        return $next($request);
    }
} 