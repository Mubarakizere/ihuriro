<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            return redirect()->route('admin.login')
                ->with('error', 'Please login as admin to access this area.');
        }

        if (auth()->user()->is_active === false) {
            auth()->logout();
            return redirect()->route('admin.login')
                ->with('error', 'Your account access has been revoked.');
        }

        return $next($request);
    }
}
