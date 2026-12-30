@extends('layouts.app')

@section('title', 'My Bookings - IHURIRO')

@section('content')
<!-- Editorial Header + Lookup Bar -->
<section class="relative bg-[#0d1526] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="/images/categories/lashes.png" alt="IHURIRO Appointments" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(13,21,38,0.96) 0%, rgba(15,37,87,0.85) 100%);"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="max-w-2xl mb-8">
            <h1 class="font-display text-3xl sm:text-5xl font-bold text-white mb-3">
                My <span class="text-[#d8b467]">Bookings</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed m-0">
                @auth
                    Showing appointments for <span class="text-white font-semibold">{{ $authEmail }}</span>, or search by booking reference.
                @else
                    Enter your booking reference or email address to track your appointment status or cancel.
                @endauth
            </p>
        </div>

        <!-- Lookup Form -->
        <form method="GET" action="{{ route('booking.my-bookings') }}"
              class="bg-white/95 backdrop-blur p-2 rounded-xl shadow-xl grid grid-cols-1 sm:grid-cols-12 gap-2 max-w-3xl">
            <div class="sm:col-span-5 relative">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                </svg>
                <input type="text" name="reference" value="{{ request('reference') }}" placeholder="Reference (e.g. IHU-XXXXXXXX)"
                       class="w-full pl-10 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
            </div>

            <div class="sm:col-span-5 relative border-t sm:border-t-0 sm:border-l border-slate-200">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <input type="email" name="email" value="{{ request('email', $authEmail ?? '') }}" placeholder="Email address"
                       class="w-full pl-10 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <button type="submit"
                        class="w-full h-full py-2.5 px-4 bg-[#c59b49] hover:bg-[#b58b3a] text-white text-xs font-bold tracking-wider uppercase rounded-lg border-none cursor-pointer transition-colors">
                    Find
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Bookings List -->
<section class="py-12 bg-[#f8fafc] min-h-[60vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif

        @if($searched)
            <!-- Status Filter Pills -->
            <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                <div class="flex flex-wrap items-center gap-1.5">
                    <a href="{{ route('booking.my-bookings', request()->except('status')) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
                       {{ !request('status') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                        All
                    </a>
                    @foreach(['pending', 'confirmed', 'completed', 'cancelled'] as $st)
                        <a href="{{ route('booking.my-bookings', array_merge(request()->all(), ['status' => $st])) }}"
                           class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
                           {{ request('status') === $st ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                            {{ ucfirst($st) }}
                        </a>
                    @endforeach
                </div>

                <span class="text-xs font-medium text-slate-500 tabular-nums">
                    {{ $bookings->count() }} {{ Str::plural('appointment', $bookings->count()) }}
                </span>
            </div>

            @if($bookings->count() > 0)
                <div class="space-y-4">
                    @foreach($bookings as $booking)
                        <div class="bg-white border border-slate-200 hover:border-[#0f2557]/30 rounded-xl p-5 transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-5">
                            <div class="space-y-2 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-[#0f2557] text-xs font-mono font-bold">
                                        {{ $booking->booking_reference }}
                                    </span>
                                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-md {{ $booking->status_badge_class }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>

                                <h2 class="font-display text-lg font-bold text-slate-900 m-0">
                                    {{ $booking->service->name ?? 'Service' }}
                                </h2>

                                <div class="flex flex-wrap gap-x-5 gap-y-1 text-xs text-slate-600">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>
                                        <strong class="text-slate-800">{{ $booking->provider->name ?? 'IHURIRO' }}</strong>
                                        @if($booking->provider)
                                            — {{ $booking->provider->address }}, {{ $booking->provider->district ?? $booking->provider->city }}
                                        @endif
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $booking->formatted_date }} • {{ $booking->formatted_time }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3 shrink-0 pt-3 sm:pt-0 border-t sm:border-t-0 border-slate-100">
                                <span class="font-display text-lg font-bold text-slate-900 tabular-nums">
                                    {{ number_format($booking->total_price_rwf) }} RWF
                                </span>

                                <div class="flex items-center gap-2">
                                    @if($booking->service)
                                        <a href="{{ route('booking.create', ['service' => $booking->service->slug]) }}"
                                           class="px-3 py-1.5 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline">
                                            Book Again
                                        </a>
                                    @endif
                                    @if(in_array($booking->status, ['pending', 'confirmed']))
                                        <button type="button"
                                                onclick="openClientCancelModal('{{ route('booking.cancel', $booking) }}', '{{ $booking->booking_reference }}', '{{ $booking->customer_email }}')"
                                                class="px-3 py-1.5 text-xs font-semibold text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 cursor-pointer">
                                            Cancel
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white border border-slate-200 rounded-xl p-12 text-center">
                    <p class="text-slate-600 text-sm mb-3">No bookings found for your search.</p>
                    <a href="{{ route('booking.create') }}"
                       class="inline-flex px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg no-underline hover:bg-[#1a3a7a]">
                        Book an Appointment →
                    </a>
                </div>
            @endif
        @else
            <div class="bg-white border border-slate-200 rounded-xl p-12 text-center">
                <p class="text-slate-600 text-sm mb-2">Enter your booking reference or email above to view your appointments.</p>
                <p class="text-xs text-slate-400">
                    Or <a href="{{ route('login') }}" class="text-[#0f2557] font-semibold hover:underline">sign in</a> to view your bookings automatically.
                </p>
            </div>
        @endif
    </div>
</section>

<!-- Client Cancel Modal -->
<div id="client-cancel-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeClientCancelModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <h3 class="text-base font-bold text-slate-900 mb-1.5">Cancel Appointment</h3>
        <p class="text-xs text-slate-600 mb-5 leading-relaxed">
            Are you sure you want to cancel booking <strong id="cc-ref" class="font-mono text-slate-900"></strong>?
        </p>
        <form id="cc-form" method="POST" action="" class="flex items-center justify-end gap-2.5">
            @csrf
            @method('PATCH')
            <input type="hidden" id="cc-email" name="customer_email" value="">
            <button type="button" onclick="closeClientCancelModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg cursor-pointer hover:bg-slate-50">
                Keep Booking
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg cursor-pointer hover:bg-red-700">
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
