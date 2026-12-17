<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Check karo user login hai aur Admin hai
        if (!auth()->check() || !in_array(auth()->user()->role->name ?? '', ['admin', 'super_admin'])) {
            abort(403, 'Access Denied: Admins only.');
        }

        return $next($request);
    }
}