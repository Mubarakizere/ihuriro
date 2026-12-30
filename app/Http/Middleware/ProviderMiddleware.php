<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProviderMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user || !$user->isProvider()) {
            return redirect()->route('provider.login')
                ->with('error', 'Please login with a service provider account to access this area.');
        }

        if ($user->is_active === false) {
            auth()->logout();
            return redirect()->route('provider.login')
                ->with('error', 'Your account access has been revoked by an administrator.');
        }

        if (!$user->provider->is_active) {
            auth()->logout();
            return redirect()->route('provider.login')
                ->with('error', 'Your provider account is currently inactive. Please contact the administrator.');
        }

        return $next($request);
    }
}
