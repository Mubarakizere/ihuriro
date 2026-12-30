@extends('layouts.admin')

@section('title', 'Bookings')
@section('page-title', 'All Bookings')

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">All Bookings</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $bookings->total() }} {{ Str::plural('booking', $bookings->total()) }} across all providers</p>
    </div>
</div>

<!-- Status Tabs -->
<div class="flex flex-wrap items-center gap-1.5 mb-4">
    <a href="{{ route('admin.bookings.index', request()->except(['status', 'page'])) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
       {{ !request('status') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
        All ({{ $statusCounts->sum() }})
    </a>
    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
        <a href="{{ route('admin.bookings.index', array_merge(request()->except('page'), ['status' => $st])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
           {{ request('status') === $st ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            {{ ucfirst($st) }} ({{ $statusCounts[$st] ?? 0 }})
        </a>
    @endforeach
</div>

<!-- Filters -->
<div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
    <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-2.5">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif

        <div class="relative flex-1 min-w-[200px]">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref, client name, email, phone..."
                   class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        </div>

        <select name="provider_id" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">
            <option value="">All Providers</option>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}" {{ request('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
            @endforeach
        </select>

        <input type="date" name="date" value="{{ request('date') }}"
               class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">

        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">
            Filter
        </button>

        @if(request()->hasAny(['search', 'provider_id', 'status', 'date']))
            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 no-underline">Reset</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200">
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Ref</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Client</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Service</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Schedule</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Details</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($bookings as $booking)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-2.5 px-4 text-xs font-mono font-semibold text-[#0f2557]">{{ $booking->booking_reference }}</td>
                        <td class="py-2.5 px-4">
                            <div class="text-xs font-semibold text-slate-900">{{ $booking->customer_name }}</div>
                            <div class="text-[11px] text-slate-400">{{ $booking->customer_phone }}</div>
                        </td>
                        <td class="py-2.5 px-4 text-xs text-slate-700">{{ $booking->provider->name ?? '—' }}</td>
                        <td class="py-2.5 px-4 text-xs text-slate-700">{{ $booking->service->name ?? '—' }}</td>
                        <td class="py-2.5 px-4 text-xs text-slate-600 tabular-nums">
                            {{ $booking->booking_date->format('M j, Y') }} • {{ $booking->formatted_time }}
                        </td>
                        <td class="py-2.5 px-4 text-xs font-semibold text-slate-900 text-right tabular-nums">{{ number_format($booking->total_price_rwf) }} RWF</td>
                        <td class="py-2.5 px-4">
                            <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}" class="m-0">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                        class="px-2 py-1 text-[11px] font-semibold rounded-md border border-slate-200 bg-white cursor-pointer">
                                    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                                        <option value="{{ $st }}" {{ $booking->status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="py-2.5 px-4 text-right">
                            @php
                                $bookingModalData = [
                                    'ref' => $booking->booking_reference,
                                    'client' => $booking->customer_name,
                                    'email' => $booking->customer_email,
                                    'phone' => $booking->customer_phone,
                                    'provider' => $booking->provider->name ?? '—',
                                    'service' => $booking->service->name ?? '—',
                                    'date' => $booking->formatted_date,
                                    'time' => $booking->formatted_time,
                                    'price' => number_format($booking->total_price_rwf) . ' RWF',
                                    'status' => ucfirst($booking->status),
                                    'notes' => $booking->notes ?: 'No special notes',
                                ];
                            @endphp
                            <button type="button"
                                    onclick='openBookingModal(@json($bookingModalData))'
                                    class="px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 cursor-pointer">
                                View
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-xs text-slate-400">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
            {{ $bookings->withQueryString()->links() }}
        </div>
    @endif
</div>

<!-- Booking Details Modal -->
<div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeBookingModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Booking Details</h3>
                <p id="bm-ref" class="text-xs font-mono text-[#0f2557] m-0 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeBookingModal()" class="text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer text-lg">×</button>
        </div>
        <dl class="space-y-2.5 text-xs">
            <div class="flex justify-between"><dt class="text-slate-500">Client</dt><dd id="bm-client" class="font-semibold text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Phone</dt><dd id="bm-phone" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd id="bm-email" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Provider</dt><dd id="bm-provider" class="font-medium text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Service</dt><dd id="bm-service" class="font-medium text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Schedule</dt><dd id="bm-schedule" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Price</dt><dd id="bm-price" class="font-bold text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd id="bm-status" class="font-semibold text-slate-900 m-0"></dd></div>
            <div class="pt-2 border-t border-slate-100">
                <dt class="text-slate-500 mb-1">Notes</dt>
                <dd id="bm-notes" class="text-slate-700 bg-slate-50 p-2.5 rounded-lg m-0"></dd>
            </div>
        </dl>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openBookingModal(d) {
    document.getElementById('bm-ref').textContent = d.ref;
    document.getElementById('bm-client').textContent = d.client;
    document.getElementById('bm-phone').textContent = d.phone;
    document.getElementById('bm-email').textContent = d.email;
    document.getElementById('bm-provider').textContent = d.provider;
    document.getElementById('bm-service').textContent = d.service;
    document.getElementById('bm-schedule').textContent = d.date + ' • ' + d.time;
    document.getElementById('bm-price').textContent = d.price;
    document.getElementById('bm-status').textContent = d.status;
    document.getElementById('bm-notes').textContent = d.notes;
    const m = document.getElementById('booking-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeBookingModal() {
    const m = document.getElementById('booking-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeBookingModal(); });
</script>
@endpush
