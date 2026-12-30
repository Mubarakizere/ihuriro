<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;

class ProviderDashboardController extends Controller
{
    public function index()
    {
        $provider = auth()->user()->provider;

        $stats = [
            'total_services' => $provider->services()->count(),
            'active_services' => $provider->services()->where('is_active', true)->count(),
            'total_bookings' => $provider->bookings()->count(),
            'pending_bookings' => $provider->bookings()->where('status', 'pending')->count(),
            'revenue_rwf' => $provider->bookings()->whereIn('status', ['confirmed', 'completed'])->sum('total_price_rwf'),
        ];

        $recentBookings = $provider->bookings()
            ->with('service')
            ->latest()
            ->take(8)
            ->get();

        return view('provider.dashboard', compact('provider', 'stats', 'recentBookings'));
    }
}
