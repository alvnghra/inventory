<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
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
        if (!Auth::check() || !Auth::user()->hasAnyRole([User::ROLE_ADMIN, User::ROLE_SUPERADMIN])) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Tidak memiliki hak akses'], 403);
            }
            
            return redirect()->route('dashboard')->with('error', 'Anda tidak memiliki hak akses ke halaman tersebut');
        }
        
        return $next($request);
    }
} 