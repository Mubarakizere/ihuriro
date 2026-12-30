<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (
            $request->isMethod('GET')
            && !$request->ajax()
            && !$request->is('admin*', 'provider*', 'api/*', 'deploy/*', 'up')
        ) {
            try {
                $ua = strtolower((string) $request->userAgent());
                $device = 'desktop';
                if (str_contains($ua, 'ipad') || str_contains($ua, 'tablet')) {
                    $device = 'tablet';
                } elseif (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
                    $device = 'mobile';
                }

                $ipHash = hash('sha256', ($request->ip() ?? '0.0.0.0') . '|' . $ua);

                Visit::create([
                    'ip_hash' => $ipHash,
                    'path' => '/' . ltrim($request->path(), '/'),
                    'device_type' => $device,
                    'visited_date' => now()->toDateString(),
                ]);
            } catch (\Throwable $e) {
                // Never break public requests if visits table is not migrated yet
            }
        }

        return $response;
    }
}
