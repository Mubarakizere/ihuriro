@extends('layouts.provider')

@section('title', 'Bookings')
@section('page-title', 'My Bookings')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">My Bookings</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $bookings->total() }} {{ Str::plural('booking', $bookings->total()) }} for {{ $provider->name }}</p>
    </div>
</div>

<!-- Status Tabs -->
<div class="flex flex-wrap items-center gap-1.5 mb-4">
    <a href="{{ route('provider.bookings.index', request()->except(['status', 'page'])) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
       {{ !request('status') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
        All ({{ $statusCounts->sum() }})
    </a>
    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
        <a href="{{ route('provider.bookings.index', array_merge(request()->except('page'), ['status' => $st])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
           {{ request('status') === $st ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            {{ ucfirst($st) }} ({{ $statusCounts[$st] ?? 0 }})
        </a>
    @endforeach
</div>

<!-- Filters -->
<div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
    <form method="GET" action="{{ route('provider.bookings.index') }}" class="flex flex-wrap items-center gap-2.5">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Ref, client name, phone..."
               class="flex-1 min-w-[200px] px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        <input type="date" name="date" value="{{ request('date') }}"
               class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700">
        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">Filter</button>
        @if(request()->hasAny(['search', 'status', 'date']))
            <a href="{{ route('provider.bookings.index') }}" class="px-3 py-2 text-xs text-slate-500 no-underline">Reset</a>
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
                        <td class="py-2.5 px-4 text-xs text-slate-700">{{ $booking->service->name ?? '—' }}</td>
                        <td class="py-2.5 px-4 text-xs text-slate-600 tabular-nums">{{ $booking->booking_date->format('M j, Y') }} • {{ $booking->formatted_time }}</td>
                        <td class="py-2.5 px-4 text-xs font-semibold text-slate-900 text-right tabular-nums">{{ number_format($booking->total_price_rwf) }} RWF</td>
                        <td class="py-2.5 px-4">
                            <form method="POST" action="{{ route('provider.bookings.update-status', $booking) }}" class="m-0">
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
                                $providerBookingModalData = [
                                    'ref' => $booking->booking_reference,
                                    'client' => $booking->customer_name,
                                    'email' => $booking->customer_email,
                                    'phone' => $booking->customer_phone,
                                    'service' => $booking->service->name ?? '—',
                                    'date' => $booking->formatted_date,
                                    'time' => $booking->formatted_time,
                                    'price' => number_format($booking->total_price_rwf) . ' RWF',
                                    'status' => ucfirst($booking->status),
                                    'notes' => $booking->notes ?: 'No special notes',
                                ];
                            @endphp
                            <button type="button"
                                    onclick='openProviderBookingModal(@json($providerBookingModalData))'
                                    class="px-2.5 py-1 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 cursor-pointer">
                                View
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-xs text-slate-400">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">{{ $bookings->withQueryString()->links() }}</div>
    @endif
</div>

<!-- Booking Details Modal -->
<div id="p-booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeProviderBookingModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Booking Details</h3>
                <p id="pbm-ref" class="text-xs font-mono text-[#0f2557] m-0 mt-0.5"></p>
            </div>
            <button type="button" onclick="closeProviderBookingModal()" class="text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer text-lg">×</button>
        </div>
        <dl class="space-y-2.5 text-xs">
            <div class="flex justify-between"><dt class="text-slate-500">Client</dt><dd id="pbm-client" class="font-semibold text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Phone</dt><dd id="pbm-phone" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Email</dt><dd id="pbm-email" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Service</dt><dd id="pbm-service" class="font-medium text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Schedule</dt><dd id="pbm-schedule" class="text-slate-800 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Price</dt><dd id="pbm-price" class="font-bold text-slate-900 m-0"></dd></div>
            <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd id="pbm-status" class="font-semibold text-slate-900 m-0"></dd></div>
            <div class="pt-2 border-t border-slate-100">
                <dt class="text-slate-500 mb-1">Notes</dt>
                <dd id="pbm-notes" class="text-slate-700 bg-slate-50 p-2.5 rounded-lg m-0"></dd>
            </div>
        </dl>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openProviderBookingModal(d) {
    document.getElementById('pbm-ref').textContent = d.ref;
    document.getElementById('pbm-client').textContent = d.client;
    document.getElementById('pbm-phone').textContent = d.phone;
    document.getElementById('pbm-email').textContent = d.email;
    document.getElementById('pbm-service').textContent = d.service;
    document.getElementById('pbm-schedule').textContent = d.date + ' • ' + d.time;
    document.getElementById('pbm-price').textContent = d.price;
    document.getElementById('pbm-status').textContent = d.status;
    document.getElementById('pbm-notes').textContent = d.notes;
    const m = document.getElementById('p-booking-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeProviderBookingModal() {
    const m = document.getElementById('p-booking-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeProviderBookingModal(); });
</script>
@endpush
