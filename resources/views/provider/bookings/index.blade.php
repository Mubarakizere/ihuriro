@extends('layouts.provider')

@section('title', 'Bookings')
@section('page-title', 'My Bookings')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0f2557]" style="font-family: 'Outfit', sans-serif;">Manage Bookings</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $bookings->total() }} bookings for {{ $provider->name }}</p>
    </div>
</div>

<div class="content-card p-4 mb-6">
    <form method="GET" action="{{ route('provider.bookings.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref, client name, phone..."
               class="flex-1 min-w-[200px] px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
        <select name="status" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            <option value="">All Statuses</option>
            @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
        <button type="submit" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl border border-slate-200 cursor-pointer">
            Filter
        </button>
    </form>
</div>

<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Reference</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Client</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Service</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Date & Time</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Price</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-b border-slate-100">
                        <td class="py-4 px-5 text-xs font-mono font-semibold text-[#0f2557]">{{ $booking->booking_reference }}</td>
                        <td class="py-4 px-5">
                            <div class="text-sm font-semibold text-slate-800">{{ $booking->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $booking->customer_phone }}</div>
                        </td>
                        <td class="py-4 px-5 text-sm text-slate-700">{{ $booking->service->name ?? '—' }}</td>
                        <td class="py-4 px-5 text-sm text-slate-600">
                            <div>{{ $booking->booking_date->format('M j, Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->formatted_time }}</div>
                        </td>
                        <td class="py-4 px-5 text-sm font-semibold text-[#0f2557]">{{ number_format($booking->total_price_rwf) }} RWF</td>
                        <td class="py-4 px-5">
                            <form method="POST" action="{{ route('provider.bookings.update-status', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="px-2.5 py-1 text-xs font-semibold rounded-lg border border-slate-200 bg-white cursor-pointer">
                                    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $booking->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-500 text-sm">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $bookings->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
