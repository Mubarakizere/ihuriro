@extends('layouts.provider')

@section('title', 'Dashboard')
@section('page-title', $provider->name . ' — Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="content-card p-6">
        <div class="text-3xl font-bold text-[#0f2557]" style="font-family: 'Outfit', sans-serif;">{{ $stats['total_services'] }}</div>
        <p class="text-sm text-slate-500 mt-1">My Services ({{ $stats['active_services'] }} active)</p>
    </div>
    <div class="content-card p-6">
        <div class="text-3xl font-bold text-amber-600" style="font-family: 'Outfit', sans-serif;">{{ $stats['pending_bookings'] }}</div>
        <p class="text-sm text-slate-500 mt-1">Pending Bookings</p>
    </div>
    <div class="content-card p-6">
        <div class="text-3xl font-bold text-purple-600" style="font-family: 'Outfit', sans-serif;">{{ $stats['total_bookings'] }}</div>
        <p class="text-sm text-slate-500 mt-1">Total Bookings</p>
    </div>
    <div class="content-card p-6">
        <div class="text-3xl font-bold text-emerald-600" style="font-family: 'Outfit', sans-serif;">{{ number_format($stats['revenue_rwf']) }} RWF</div>
        <p class="text-sm text-slate-500 mt-1">Confirmed Revenue</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="content-card p-6">
        <h3 class="text-lg font-bold text-[#0f2557] mb-4" style="font-family: 'Outfit', sans-serif;">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('provider.services.create') }}" class="block p-3 rounded-xl bg-blue-50 hover:bg-blue-100 text-sm font-semibold text-[#0f2557]">
                + Add New Service
            </a>
            <a href="{{ route('provider.bookings.index') }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-700">
                Manage Bookings
            </a>
            <a href="{{ route('provider.profile.edit') }}" class="block p-3 rounded-xl bg-slate-50 hover:bg-slate-100 text-sm font-semibold text-slate-700">
                Update Salon Location & Hours
            </a>
        </div>
    </div>

    <div class="lg:col-span-2 content-card p-6">
        <h3 class="text-lg font-bold text-[#0f2557] mb-4" style="font-family: 'Outfit', sans-serif;">Recent Bookings</h3>
        @if($recentBookings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-100">
                            <th class="text-left py-3 px-2 text-xs font-semibold text-slate-500 uppercase">Client</th>
                            <th class="text-left py-3 px-2 text-xs font-semibold text-slate-500 uppercase">Service</th>
                            <th class="text-left py-3 px-2 text-xs font-semibold text-slate-500 uppercase">Date</th>
                            <th class="text-left py-3 px-2 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                            <tr class="border-b border-slate-50">
                                <td class="py-3 px-2 text-sm font-medium text-slate-800">{{ $booking->customer_name }}</td>
                                <td class="py-3 px-2 text-sm text-slate-600">{{ $booking->service->name ?? '—' }}</td>
                                <td class="py-3 px-2 text-sm text-slate-600">{{ $booking->booking_date->format('M j') }} • {{ $booking->formatted_time }}</td>
                                <td class="py-3 px-2">
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $booking->status_badge_class }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-sm text-slate-500 py-8 text-center">No bookings yet.</p>
        @endif
    </div>
</div>
@endsection
