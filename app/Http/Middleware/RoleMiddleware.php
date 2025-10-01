<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Check if user is authenticated
        if (!auth()->check()) {
            abort(403, 'Unauthorized - Please log in.');
        }
    
        // 2. Check if user has the required role
        if (!auth()->user()->hasRole($role)) {
            abort(403, 'Unauthorized - Insufficient permissions.');
        }
    
        // 3. If both checks pass, allow access
        return $next($request);
    }
}
