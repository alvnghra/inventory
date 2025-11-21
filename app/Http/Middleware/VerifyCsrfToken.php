<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;
use Illuminate\Support\Facades\Log;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Approval routes - allow all without CSRF check
        'approvals/*/approve-alt',
        'approvals/*/reject-alt',
    ];
    
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, \Closure $next)
    {
        // Log all approval-related requests for debugging
        if (strpos($request->getRequestUri(), '/approvals/') !== false) {
            Log::info('Approval request received', [
                'uri' => $request->getRequestUri(),
                'method' => $request->method(),
                'path' => $request->path()
            ]);
        }
        
        return parent::handle($request, $next);
    }
} 