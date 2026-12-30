@extends('layouts.admin')

@section('title', 'Bookings')
@section('page-title', 'All Bookings')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0f2557]" style="font-family: 'Outfit', sans-serif;">Manage Bookings</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $bookings->total() }} bookings total</p>
    </div>
</div>

<div class="content-card p-4 mb-6">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref, client name, email, phone..."
               class="flex-1 min-w-[200px] px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
        <select name="provider_id" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none">
            <option value="">All Providers</option>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}" {{ request('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
            @endforeach
        </select>
        <select name="status" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none">
            <option value="">All Statuses</option>
            @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <input type="date" name="date" value="{{ request('date') }}"
               class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none">
        <button type="submit" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl border border-slate-200 cursor-pointer">
            Filter
        </button>
        @if(request()->hasAny(['search', 'provider_id', 'status', 'date']))
            <a href="{{ route('admin.bookings.index') }}" class="px-4 py-2.5 text-slate-500 text-sm font-medium">Clear</a>
        @endif
    </form>
</div>

<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Reference</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Client</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Service</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Date & Time</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                        <td class="py-4 px-5 text-xs font-mono font-semibold text-[#0f2557]">{{ $booking->booking_reference }}</td>
                        <td class="py-4 px-5">
                            <div class="text-sm font-semibold text-slate-800">{{ $booking->customer_name }}</div>
                            <div class="text-xs text-slate-500">{{ $booking->customer_phone }} • {{ $booking->customer_email }}</div>
                        </td>
                        <td class="py-4 px-5 text-sm text-slate-700">{{ $booking->provider->name ?? '—' }}</td>
                        <td class="py-4 px-5 text-sm text-slate-700">{{ $booking->service->name ?? '—' }}</td>
                        <td class="py-4 px-5 text-sm text-slate-600">
                            <div>{{ $booking->booking_date->format('M j, Y') }}</div>
                            <div class="text-xs text-slate-400">{{ $booking->formatted_time }}</div>
                        </td>
                        <td class="py-4 px-5 text-sm font-semibold text-[#0f2557]">{{ number_format($booking->total_price_rwf) }} RWF</td>
                        <td class="py-4 px-5">
                            <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}">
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
                        <td colspan="7" class="py-12 text-center text-slate-500 text-sm">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $bookings->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
