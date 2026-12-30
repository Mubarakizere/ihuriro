@extends('layouts.app')

@section('title', 'My Bookings - IHURIRO')

@section('content')
<section class="bg-[#0f2557] text-white pt-28 pb-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-display text-3xl sm:text-4xl font-bold mb-3">My Bookings</h1>
        <p class="text-blue-100 text-sm sm:text-base">Enter your booking reference or email address to check your appointment status or cancel.</p>
    </div>
</section>

<section class="py-12 bg-[#f8fafc] min-h-[65vh]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        <!-- Lookup Form -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 mb-8 shadow-sm">
            <form method="GET" action="{{ route('booking.my-bookings') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label for="reference" class="block text-xs font-semibold text-slate-600 mb-1">Booking Reference</label>
                    <input type="text" id="reference" name="reference" value="{{ request('reference') }}" placeholder="e.g. IHU-XXXXXXXX"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:border-[#0f2557]">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-600 mb-1">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ request('email') }}" placeholder="you@example.com"
                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm focus:outline-none focus:bg-white focus:border-[#0f2557]">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full py-2.5 px-4 bg-[#0f2557] text-white text-sm font-semibold rounded-lg hover:bg-[#1a3a7a] border-none cursor-pointer">
                        Find Bookings
                    </button>
                </div>
            </form>
        </div>

        @if($searched)
            @if($bookings->count() > 0)
                <div class="space-y-4">
                    @foreach($bookings as $booking)
                        <div class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2.5">
                                    <span class="text-xs font-mono font-bold text-[#0f2557]">{{ $booking->booking_reference }}</span>
                                    <span class="px-2 py-0.5 text-[11px] font-semibold rounded {{ $booking->status_badge_class }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                                <h3 class="font-display text-lg font-bold text-slate-900">{{ $booking->service->name ?? 'Service' }}</h3>
                                <p class="text-xs text-slate-600">
                                    Salon: <span class="font-semibold text-slate-800">{{ $booking->provider->name ?? 'IHURIRO' }}</span>
                                    @if($booking->provider)
                                        • {{ $booking->provider->address }}, {{ $booking->provider->district ?? $booking->provider->city }}
                                    @endif
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $booking->formatted_date }} at {{ $booking->formatted_time }}
                                </p>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0">
                                <span class="font-display text-lg font-bold text-[#0f2557]">{{ number_format($booking->total_price_rwf) }} RWF</span>
                                @if(in_array($booking->status, ['pending', 'confirmed']))
                                    <button type="button"
                                            onclick="openClientCancelModal('{{ route('booking.cancel', $booking) }}', '{{ $booking->booking_reference }}', '{{ $booking->customer_email }}')"
                                            class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 cursor-pointer">
                                        Cancel Booking
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-slate-200 rounded-xl p-10 text-center">
                    <p class="text-slate-600 text-sm mb-3">No bookings matched that reference or email.</p>
                    <a href="{{ route('booking.create') }}" class="text-sm font-semibold text-[#0f2557] hover:underline">Book a new appointment →</a>
                </div>
            @endif
        @endif
    </div>
</section>

<!-- Client Cancel Modal -->
<div id="client-cancel-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeClientCancelModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <h3 class="text-base font-bold text-slate-900 mb-2">Cancel Booking</h3>
        <p class="text-xs text-slate-600 mb-4">
            Are you sure you want to cancel booking <strong id="cc-ref" class="font-mono text-slate-900"></strong>?
        </p>
        <form id="cc-form" method="POST" action="" class="flex items-center justify-end gap-2.5">
            @csrf
            @method('PATCH')
            <input type="hidden" id="cc-email" name="customer_email" value="">
            <button type="button" onclick="closeClientCancelModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg cursor-pointer">
                Keep Booking
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg cursor-pointer">
                Yes, Cancel
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openClientCancelModal(actionUrl, ref, email) {
    document.getElementById('cc-form').action = actionUrl;
    document.getElementById('cc-ref').textContent = ref;
    document.getElementById('cc-email').value = email;
    const m = document.getElementById('client-cancel-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeClientCancelModal() {
    const m = document.getElementById('client-cancel-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeClientCancelModal(); });
</script>
@endpush
