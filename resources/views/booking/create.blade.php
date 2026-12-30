@extends('layouts.app')

@section('title', 'Book Appointment - IHURIRO')

@section('content')
<div class="min-h-[calc(100vh-100px)] bg-[#f1f5f9] py-6 sm:py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        <!-- LatePoint-Style 3-Zone Booking Container -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-12 min-h-[620px]">

            <!-- ZONE 1 (LEFT): Steps Sidebar -->
            <aside class="lg:col-span-3 bg-[#0d1526] text-white p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between lg:block mb-6">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-widest text-[#d8b467] m-0">Appointment</p>
                            <h1 class="font-display text-lg font-bold text-white m-0 mt-0.5">Book a Visit</h1>
                        </div>
                        <span class="lg:hidden text-xs font-semibold text-slate-300">
                            Step <span id="mobile-step-num">{{ $initialStep }}</span> / 5
                        </span>
                    </div>

                    <!-- Step List -->
                    <nav class="grid grid-cols-5 lg:grid-cols-1 gap-2 lg:gap-1" id="lp-steps-nav">
                        @foreach([
                            1 => ['title' => 'Salon', 'sub' => 'Choose location'],
                            2 => ['title' => 'Service', 'sub' => 'Select treatment'],
                            3 => ['title' => 'Date & Time', 'sub' => 'Pick a slot'],
                            4 => ['title' => 'Details', 'sub' => 'Your info'],
                            5 => ['title' => 'Confirm', 'sub' => 'Review & book'],
                        ] as $num => $stepInfo)
                            <button type="button" onclick="jumpToStep({{ $num }})" data-step-btn="{{ $num }}"
                                    class="lp-step-btn flex items-center gap-3 p-2 lg:px-3 lg:py-2.5 rounded-xl text-left bg-transparent border-none cursor-pointer transition-colors w-full">
                                <span class="lp-step-circle w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0 transition-colors border border-white/20 text-slate-300">
                                    {{ $num }}
                                </span>
                                <span class="hidden lg:block min-w-0">
                                    <span class="block text-xs font-semibold text-slate-200 truncate lp-step-title">{{ $stepInfo['title'] }}</span>
                                    <span class="block text-[11px] text-slate-400 truncate">{{ $stepInfo['sub'] }}</span>
                                </span>
                            </button>
                        @endforeach
                    </nav>
                </div>

                <!-- Help Footer -->
                <div class="hidden lg:block pt-6 mt-6 border-t border-white/10 text-xs">
                    <p class="text-slate-400 m-0">Need assistance?</p>
                    <a href="tel:+250780159059" class="text-[#d8b467] font-semibold hover:underline no-underline mt-0.5 inline-block">
                        +250 780 159 059
                    </a>
                </div>
            </aside>

            <!-- ZONE 2 (CENTER): Active Step Workspace -->
            <div class="lg:col-span-6 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-200 bg-white">
                <form id="booking-form" class="flex-1 flex flex-col justify-between">
                    @csrf

                    <!-- STEP 1: LOCATION & SALON -->
                    <div id="step-1" class="lp-panel p-6 sm:p-8 flex-1 overflow-y-auto max-h-[560px]">
                        <div class="mb-5">
                            <h2 class="font-display text-xl font-bold text-slate-900 m-0">Choose Salon &amp; Location</h2>
                            <p class="text-xs text-slate-500 mt-1 m-0">Select a salon near you or anywhere across Rwanda &amp; Kenya.</p>
                        </div>

                        <!-- City Pills + GPS -->
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-4">
                            <div class="flex flex-wrap gap-1.5" id="city-filter-pills">
                                <button type="button" onclick="filterSalonsByCity('')" data-city=""
                                        class="city-pill px-2.5 py-1 rounded-md text-xs font-semibold bg-[#0f2557] text-white border border-[#0f2557] cursor-pointer">
                                    All
                                </button>
                                @foreach($cities as $city)
                                    <button type="button" onclick="filterSalonsByCity('{{ $city }}')" data-city="{{ $city }}"
                                            class="city-pill px-2.5 py-1 rounded-md text-xs font-medium bg-slate-50 text-slate-600 border border-slate-200 hover:border-[#0f2557] cursor-pointer">
                                        {{ $city }}
                                    </button>
                                @endforeach
                            </div>

                            <button type="button" onclick="sortSalonsByGps()" id="gps-sort-btn"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-[#0f2557] text-xs font-semibold border-none cursor-pointer transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span id="gps-sort-label">Near Me</span>
                            </button>
                        </div>

                        <!-- Search Salons -->
                        <input type="text" id="salon-search-input" oninput="renderSalons()" placeholder="Search salon name or street..."
                               class="w-full px-3.5 py-2 mb-4 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">

                        <!-- Salons List -->
                        <div id="salons-list" class="space-y-2.5"></div>
                    </div>

                    <!-- STEP 2: SERVICE SELECTION -->
                    <div id="step-2" class="lp-panel hidden p-6 sm:p-8 flex-1 overflow-y-auto max-h-[560px]">
                        <div class="mb-4">
                            <h2 class="font-display text-xl font-bold text-slate-900 m-0">Select a Service</h2>
                            <p class="text-xs text-slate-500 mt-1 m-0">Services &amp; prices at <strong id="step2-salon-name" class="text-slate-800"></strong></p>
                        </div>

                        <!-- Category Tabs + Search -->
                        <div class="flex flex-wrap gap-1.5 mb-3" id="service-category-tabs"></div>
                        <input type="text" id="service-search-input" oninput="renderServices()" placeholder="Search treatments..."
                               class="w-full px-3.5 py-2 mb-4 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">

                        <!-- Services List -->
                        <div id="services-list" class="space-y-2.5"></div>
                    </div>

                    <!-- STEP 3: DATE & TIME -->
                    <div id="step-3" class="lp-panel hidden p-6 sm:p-8 flex-1 overflow-y-auto max-h-[560px]">
                        <div class="mb-5">
                            <h2 class="font-display text-xl font-bold text-slate-900 m-0">Choose Date &amp; Time</h2>
                            <p class="text-xs text-slate-500 mt-1 m-0">Live availability for <strong id="step3-salon-name" class="text-slate-800"></strong></p>
                        </div>

                        <!-- Interactive Calendar -->
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-5">
                            <div class="flex items-center justify-between mb-3">
                                <button type="button" onclick="changeMonth(-1)" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer">‹</button>
                                <span id="calendar-month-label" class="text-xs font-bold text-slate-900 uppercase tracking-wider"></span>
                                <button type="button" onclick="changeMonth(1)" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-100 cursor-pointer">›</button>
                            </div>
                            <div class="grid grid-cols-7 gap-1 text-center text-[10px] font-semibold text-slate-400 uppercase mb-1.5">
                                <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                            </div>
                            <div id="calendar-days" class="grid grid-cols-7 gap-1 text-center"></div>
                        </div>

                        <!-- Time Slots -->
                        <div>
                            <div class="flex items-center justify-between mb-2.5">
                                <span class="text-xs font-semibold text-slate-700">Available Time Slots</span>
                                <span id="selected-date-label" class="text-[11px] text-slate-500">Select a date</span>
                            </div>
                            <div id="slots-container" class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                <p class="col-span-full text-xs text-slate-400 py-4 text-center">Pick a date on the calendar to view open slots.</p>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 4: YOUR DETAILS -->
                    <div id="step-4" class="lp-panel hidden p-6 sm:p-8 flex-1 overflow-y-auto max-h-[560px]">
                        <div class="mb-5">
                            <h2 class="font-display text-xl font-bold text-slate-900 m-0">Your Details</h2>
                            <p class="text-xs text-slate-500 mt-1 m-0">We'll send your booking reference to this email.</p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label for="customer_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name *</label>
                                <input type="text" id="customer_name" name="customer_name" value="{{ auth()->user()->name ?? '' }}" required placeholder="e.g. Aline Uwimana"
                                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="customer_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
                                    <input type="email" id="customer_email" name="customer_email" value="{{ auth()->user()->email ?? '' }}" required placeholder="you@example.com"
                                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                                </div>
                                <div>
                                    <label for="customer_phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Phone Number *</label>
                                    <input type="tel" id="customer_phone" name="customer_phone" required placeholder="+250 788 000 000"
                                           class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                                </div>
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-semibold text-slate-700 mb-1.5">Special Notes (optional)</label>
                                <textarea id="notes" name="notes" rows="3" placeholder="Any preferences or requests for your stylist..."
                                          class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 5: REVIEW & CONFIRM -->
                    <div id="step-5" class="lp-panel hidden p-6 sm:p-8 flex-1 overflow-y-auto max-h-[560px]">
                        <div class="mb-5">
                            <h2 class="font-display text-xl font-bold text-slate-900 m-0">Review &amp; Confirm</h2>
                            <p class="text-xs text-slate-500 mt-1 m-0">Double-check your appointment details before confirming.</p>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3 text-xs mb-5">
                            <div class="flex justify-between"><span class="text-slate-500">Salon</span><span id="rev-salon" class="font-semibold text-slate-900"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Location</span><span id="rev-address" class="text-slate-700"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Service</span><span id="rev-service" class="font-semibold text-slate-900"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Date &amp; Time</span><span id="rev-datetime" class="font-semibold text-slate-900"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Client</span><span id="rev-client" class="text-slate-800"></span></div>
                            <div class="flex justify-between pt-3 border-t border-slate-200 text-sm">
                                <span class="font-bold text-slate-900">Total</span>
                                <span id="rev-price" class="font-bold text-[#0f2557]"></span>
                            </div>
                        </div>

                        <label class="flex items-start gap-2.5 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" id="terms-check" class="mt-0.5 rounded border-slate-300 text-[#0f2557]">
                            <span>I confirm my appointment details and agree to arrive 10 minutes before my scheduled slot.</span>
                        </label>

                        <div id="booking-error-box" class="hidden mt-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium"></div>
                    </div>

                    <!-- CONFIRMED STATE -->
                    <div id="step-confirmed" class="lp-panel hidden p-8 flex-1 flex flex-col items-center justify-center text-center">
                        <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.25" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <h2 class="font-display text-2xl font-bold text-slate-900 mb-1">Booking Confirmed!</h2>
                        <p class="text-xs text-slate-500 mb-5">A confirmation email has been sent to you and the salon.</p>

                        <div class="w-full max-w-sm bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs space-y-2 mb-6 text-left">
                            <div class="flex justify-between"><span class="text-slate-500">Reference</span><span id="conf-ref" class="font-mono font-bold text-[#0f2557]"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Salon</span><span id="conf-salon" class="font-semibold text-slate-900"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Service</span><span id="conf-service" class="text-slate-800"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">When</span><span id="conf-when" class="text-slate-800"></span></div>
                            <div class="flex justify-between"><span class="text-slate-500">Price</span><span id="conf-price" class="font-bold text-slate-900"></span></div>
                        </div>

                        <div class="flex flex-wrap gap-2.5 justify-center">
                            <a id="conf-track-link" href="{{ route('booking.my-bookings') }}"
                               class="px-4 py-2.5 bg-[#0f2557] text-white text-xs font-semibold rounded-lg no-underline hover:bg-[#1a3a7a]">
                                Track Booking
                            </a>
                            <a href="{{ route('booking.create') }}"
                               class="px-4 py-2.5 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg no-underline hover:bg-slate-50">
                                Book Another
                            </a>
                        </div>
                    </div>

                    <!-- Center Navigation Footer -->
                    <div id="wizard-footer" class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex items-center justify-between gap-3">
                        <button type="button" id="btn-prev" onclick="prevStep()"
                                class="px-4 py-2 text-xs font-semibold text-slate-600 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                            ← Back
                        </button>
                        <button type="button" id="btn-next" onclick="nextStep()"
                                class="px-5 py-2.5 text-xs font-bold tracking-wider uppercase text-white bg-[#c59b49] hover:bg-[#b58b3a] disabled:opacity-40 disabled:cursor-not-allowed rounded-lg border-none cursor-pointer transition-colors">
                            Continue →
                        </button>
                    </div>
                </form>
            </div>

            <!-- ZONE 3 (RIGHT): Live Booking Summary Rail -->
            <aside class="lg:col-span-3 bg-[#f8fafc] p-6 flex flex-col justify-between">
                <div>
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-400 mb-4">Booking Summary</p>

                    <div class="space-y-4 text-xs">
                        <div class="pb-3 border-b border-slate-200">
                            <span class="block text-[11px] text-slate-400 mb-0.5">Salon</span>
                            <span id="sum-salon" class="block font-semibold text-slate-800">Not selected</span>
                            <span id="sum-location" class="block text-[11px] text-slate-500 mt-0.5"></span>
                        </div>

                        <div class="pb-3 border-b border-slate-200">
                            <span class="block text-[11px] text-slate-400 mb-0.5">Service</span>
                            <span id="sum-service" class="block font-semibold text-slate-800">Not selected</span>
                            <span id="sum-duration" class="block text-[11px] text-slate-500 mt-0.5"></span>
                        </div>

                        <div class="pb-3 border-b border-slate-200">
                            <span class="block text-[11px] text-slate-400 mb-0.5">Date &amp; Time</span>
                            <span id="sum-datetime" class="block font-semibold text-slate-800">Not selected</span>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 mt-6 flex items-baseline justify-between">
                    <span class="text-xs font-semibold text-slate-500">Total</span>
                    <span id="sum-price" class="font-display text-xl font-bold text-[#0f2557] tabular-nums">—</span>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const PROVIDERS = @json($providersData);
const INITIAL_STEP = {{ $initialStep }};
const PRESELECTED_PROVIDER_ID = {{ $selectedProvider?->id ?? 'null' }};
const PRESELECTED_SERVICE_ID = {{ $selectedService?->id ?? 'null' }};

let state = {
    step: INITIAL_STEP,
    cityFilter: '',
    serviceCategory: 'all',
    provider: null,
    service: null,
    date: null,
    dateDisplay: null,
    time: null,
    timeDisplay: null,
    calYear: new Date().getFullYear(),
    calMonth: new Date().getMonth(),
};

document.addEventListener('DOMContentLoaded', () => {
    if (PRESELECTED_PROVIDER_ID) {
        state.provider = PROVIDERS.find(p => p.id === PRESELECTED_PROVIDER_ID) || null;
    }
    if (state.provider && PRESELECTED_SERVICE_ID) {
        state.service = state.provider.services.find(s => s.id === PRESELECTED_SERVICE_ID) || null;
    }

    renderSalons();
    renderCalendar();
    goToStep(INITIAL_STEP);

    ['customer_name', 'customer_email', 'customer_phone', 'terms-check'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', updateNextButton);
        document.getElementById(id)?.addEventListener('change', updateNextButton);
    });
});

function goToStep(step) {
    state.step = step;
    document.querySelectorAll('.lp-panel').forEach(p => p.classList.add('hidden'));
    document.getElementById(`step-${step}`)?.classList.remove('hidden');

    const mobileNum = document.getElementById('mobile-step-num');
    if (mobileNum) mobileNum.textContent = step;

    // Update left rail indicators
    document.querySelectorAll('.lp-step-btn').forEach(btn => {
        const num = parseInt(btn.dataset.stepBtn);
        const circle = btn.querySelector('.lp-step-circle');
        const title = btn.querySelector('.lp-step-title');

        btn.classList.remove('bg-white/10');
        circle.className = 'lp-step-circle w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0 transition-colors border';
        if (num < step) {
            circle.classList.add('bg-[#c59b49]', 'border-[#c59b49]', 'text-[#0d1526]');
            circle.innerHTML = '✓';
            if (title) title.className = 'block text-xs font-semibold text-white truncate lp-step-title';
        } else if (num === step) {
            btn.classList.add('bg-white/10');
            circle.classList.add('bg-white', 'border-white', 'text-[#0d1526]');
            circle.textContent = num;
            if (title) title.className = 'block text-xs font-semibold text-[#d8b467] truncate lp-step-title';
        } else {
            circle.classList.add('border-white/20', 'text-slate-400');
            circle.textContent = num;
            if (title) title.className = 'block text-xs font-medium text-slate-400 truncate lp-step-title';
        }
    });

    if (step === 2 && state.provider) {
        document.getElementById('step2-salon-name').textContent = state.provider.name;
        renderServiceCategories();
        renderServices();
    }
    if (step === 3 && state.provider) {
        document.getElementById('step3-salon-name').textContent = state.provider.name;
    }
    if (step === 5) {
        populateReview();
    }

    document.getElementById('btn-prev').classList.toggle('invisible', step === 1);
    const nextBtn = document.getElementById('btn-next');
    nextBtn.textContent = step === 5 ? 'Confirm Booking →' : 'Continue →';

    updateSummary();
    updateNextButton();
}

function jumpToStep(target) {
    if (target < state.step) {
        goToStep(target);
    }
}

function prevStep() {
    if (state.step > 1) goToStep(state.step - 1);
}

function nextStep() {
    if (state.step < 5) {
        goToStep(state.step + 1);
    } else if (state.step === 5) {
        submitBooking();
    }
}

function updateNextButton() {
    const btn = document.getElementById('btn-next');
    let ok = false;
    if (state.step === 1) ok = !!state.provider;
    if (state.step === 2) ok = !!state.service;
    if (state.step === 3) ok = !!state.date && !!state.time;
    if (state.step === 4) {
        const n = document.getElementById('customer_name').value.trim();
        const e = document.getElementById('customer_email').value.trim();
        const p = document.getElementById('customer_phone').value.trim();
        ok = n.length > 0 && e.includes('@') && p.length > 4;
    }
    if (state.step === 5) ok = document.getElementById('terms-check').checked;
    btn.disabled = !ok;
}

function updateSummary() {
    document.getElementById('sum-salon').textContent = state.provider ? state.provider.name : 'Not selected';
    document.getElementById('sum-location').textContent = state.provider ? `${state.provider.address}, ${state.provider.city}` : '';
    document.getElementById('sum-service').textContent = state.service ? state.service.name : 'Not selected';
    document.getElementById('sum-duration').textContent = state.service ? state.service.duration : '';
    document.getElementById('sum-datetime').textContent = (state.dateDisplay && state.timeDisplay) ? `${state.dateDisplay} • ${state.timeDisplay}` : 'Not selected';
    document.getElementById('sum-price').textContent = state.service ? state.service.price_formatted : '—';
}

// STEP 1: Salons
function filterSalonsByCity(city) {
    state.cityFilter = city;
    document.querySelectorAll('.city-pill').forEach(pill => {
        const active = pill.dataset.city === city;
        pill.classList.toggle('bg-[#0f2557]', active);
        pill.classList.toggle('text-white', active);
        pill.classList.toggle('border-[#0f2557]', active);
        pill.classList.toggle('bg-slate-50', !active);
        pill.classList.toggle('text-slate-600', !active);
        pill.classList.toggle('border-slate-200', !active);
    });
    renderSalons();
}

function sortSalonsByGps() {
    if (!navigator.geolocation) return alert('Geolocation not supported.');
    document.getElementById('gps-sort-label').textContent = 'Locating...';
    navigator.geolocation.getCurrentPosition(pos => {
        const uLat = pos.coords.latitude, uLng = pos.coords.longitude;
        PROVIDERS.forEach(p => {
            if (p.latitude && p.longitude) {
                const R = 6371, dLat = (p.latitude - uLat) * Math.PI / 180, dLon = (p.longitude - uLng) * Math.PI / 180;
                const a = Math.sin(dLat/2)**2 + Math.cos(uLat*Math.PI/180)*Math.cos(p.latitude*Math.PI/180)*Math.sin(dLon/2)**2;
                p.distanceKm = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            } else {
                p.distanceKm = 99999;
            }
        });
        PROVIDERS.sort((a, b) => a.distanceKm - b.distanceKm);
        document.getElementById('gps-sort-label').textContent = 'Sorted Nearest';
        renderSalons();
    }, () => {
        document.getElementById('gps-sort-label').textContent = 'Near Me';
    });
}

function renderSalons() {
    const q = (document.getElementById('salon-search-input')?.value || '').toLowerCase().trim();
    const list = document.getElementById('salons-list');
    const filtered = PROVIDERS.filter(p => {
        const matchCity = !state.cityFilter || p.city === state.cityFilter;
        const matchQ = !q || p.name.toLowerCase().includes(q) || p.address.toLowerCase().includes(q) || (p.district || '').toLowerCase().includes(q);
        return matchCity && matchQ;
    });

    if (filtered.length === 0) {
        list.innerHTML = '<p class="text-xs text-slate-400 py-8 text-center">No salons matched your filter.</p>';
        return;
    }

    list.innerHTML = filtered.map((p, idx) => {
        const selected = state.provider && state.provider.id === p.id;
        const distBadge = (p.distanceKm && p.distanceKm < 99999)
            ? `<span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-emerald-50 text-emerald-700">${idx === 0 ? 'Nearest • ' : ''}${p.distanceKm.toFixed(1)} km</span>`
            : '';
        return `
            <div onclick="selectProvider(${p.id})"
                 class="p-3.5 rounded-xl border cursor-pointer transition-all flex items-center justify-between gap-3
                 ${selected ? 'border-[#0f2557] bg-blue-50/40 ring-1 ring-[#0f2557]' : 'border-slate-200 hover:border-[#0f2557]/50 bg-white'}">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="text-sm font-bold text-slate-900 truncate">${p.name}</span>
                        ${distBadge}
                    </div>
                    <p class="text-xs text-slate-500 truncate m-0 mt-0.5">${p.address}, ${p.city} • ${p.hours}</p>
                </div>
                <span class="text-xs font-semibold text-[#0f2557] shrink-0">${p.services.length} services →</span>
            </div>
        `;
    }).join('');
}

function selectProvider(id) {
    const picked = PROVIDERS.find(p => p.id === id);
    if (!picked) return;
    if (!state.provider || state.provider.id !== id) {
        state.service = null;
        state.time = null;
        state.timeDisplay = null;
    }
    state.provider = picked;
    state.serviceCategory = 'all';
    goToStep(2);
}

// STEP 2: Services
function renderServiceCategories() {
    const container = document.getElementById('service-category-tabs');
    const cats = new Map();
    state.provider.services.forEach(s => cats.set(s.category_slug, s.category_name));
    let html = `<button type="button" onclick="setServiceCategory('all')" class="px-2.5 py-1 rounded-md text-xs font-semibold border cursor-pointer ${state.serviceCategory === 'all' ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-slate-50 text-slate-600 border-slate-200'}">All</button>`;
    cats.forEach((name, slug) => {
        const active = state.serviceCategory === slug;
        html += `<button type="button" onclick="setServiceCategory('${slug}')" class="px-2.5 py-1 rounded-md text-xs font-medium border cursor-pointer ${active ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-slate-50 text-slate-600 border-slate-200'}">${name}</button>`;
    });
    container.innerHTML = html;
}

function setServiceCategory(slug) {
    state.serviceCategory = slug;
    renderServiceCategories();
    renderServices();
}

function renderServices() {
    const q = (document.getElementById('service-search-input')?.value || '').toLowerCase().trim();
    const list = document.getElementById('services-list');
    const filtered = state.provider.services.filter(s => {
        const matchCat = state.serviceCategory === 'all' || s.category_slug === state.serviceCategory;
        const matchQ = !q || s.name.toLowerCase().includes(q);
        return matchCat && matchQ;
    });

    if (filtered.length === 0) {
        list.innerHTML = '<p class="text-xs text-slate-400 py-8 text-center">No services found.</p>';
        return;
    }

    list.innerHTML = filtered.map(s => {
        const selected = state.service && state.service.id === s.id;
        return `
            <div onclick="selectService(${s.id})"
                 class="p-3.5 rounded-xl border cursor-pointer transition-all flex items-center justify-between gap-3
                 ${selected ? 'border-[#0f2557] bg-blue-50/40 ring-1 ring-[#0f2557]' : 'border-slate-200 hover:border-[#0f2557]/50 bg-white'}">
                <div class="min-w-0">
                    <div class="text-sm font-bold text-slate-900 truncate">${s.name}</div>
                    <div class="text-xs text-slate-500 m-0 mt-0.5">${s.category_name} • ${s.duration}</div>
                </div>
                <span class="text-xs font-bold text-[#0f2557] tabular-nums shrink-0">${s.price_formatted}</span>
            </div>
        `;
    }).join('');
}

function selectService(id) {
    state.service = state.provider.services.find(s => s.id === id) || null;
    state.time = null;
    state.timeDisplay = null;
    goToStep(3);
    if (state.date) loadSlots();
}

// STEP 3: Calendar & Slots
function changeMonth(delta) {
    state.calMonth += delta;
    if (state.calMonth < 0) { state.calMonth = 11; state.calYear--; }
    if (state.calMonth > 11) { state.calMonth = 0; state.calYear++; }
    renderCalendar();
}

function renderCalendar() {
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    document.getElementById('calendar-month-label').textContent = `${months[state.calMonth]} ${state.calYear}`;

    const firstDay = new Date(state.calYear, state.calMonth, 1).getDay();
    const daysInMonth = new Date(state.calYear, state.calMonth + 1, 0).getDate();
    const today = new Date(); today.setHours(0,0,0,0);

    let html = '';
    for (let i = 0; i < firstDay; i++) html += '<div></div>';

    for (let d = 1; d <= daysInMonth; d++) {
        const dt = new Date(state.calYear, state.calMonth, d);
        const iso = `${state.calYear}-${String(state.calMonth + 1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
        const isPast = dt < today;
        const isSel = state.date === iso;

        if (isPast) {
            html += `<span class="py-1.5 text-xs text-slate-300">${d}</span>`;
        } else {
            html += `<button type="button" onclick="pickDate('${iso}')"
                class="py-1.5 rounded-lg text-xs font-semibold border-none cursor-pointer transition-colors
                ${isSel ? 'bg-[#0f2557] text-white' : 'bg-white hover:bg-blue-50 text-slate-700'}">${d}</button>`;
        }
    }
    document.getElementById('calendar-days').innerHTML = html;
}

function pickDate(iso) {
    state.date = iso;
    state.time = null;
    state.timeDisplay = null;
    const parts = iso.split('-');
    const dt = new Date(parts[0], parts[1] - 1, parts[2]);
    state.dateDisplay = dt.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    document.getElementById('selected-date-label').textContent = state.dateDisplay;
    renderCalendar();
    updateSummary();
    updateNextButton();
    loadSlots();
}

async function loadSlots() {
    if (!state.date || !state.service) return;
    const box = document.getElementById('slots-container');
    box.innerHTML = '<p class="col-span-full text-xs text-slate-400 py-4 text-center">Loading available slots...</p>';

    try {
        const res = await fetch(`{{ route('booking.slots') }}?date=${state.date}&service_id=${state.service.id}`);
        const data = await res.json();
        if (!data.slots || data.slots.length === 0) {
            box.innerHTML = '<p class="col-span-full text-xs text-slate-400 py-4 text-center">No slots available on this date.</p>';
            return;
        }
        box.innerHTML = data.slots.map(slot => {
            const sel = state.time === slot.time;
            if (!slot.available) {
                return `<span class="py-2 px-2 rounded-lg text-xs text-center bg-slate-100 text-slate-300 line-through">${slot.display}</span>`;
            }
            return `<button type="button" onclick="pickSlot('${slot.time}', '${slot.display}')"
                class="py-2 px-2 rounded-lg text-xs font-semibold border cursor-pointer transition-colors
                ${sel ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#0f2557]'}">${slot.display}</button>`;
        }).join('');
    } catch {
        box.innerHTML = '<p class="col-span-full text-xs text-red-500 py-4 text-center">Failed to load slots.</p>';
    }
}

function pickSlot(time, display) {
    state.time = time;
    state.timeDisplay = display;
    loadSlots();
    updateSummary();
    updateNextButton();
}

// STEP 5: Review & Submit
function populateReview() {
    document.getElementById('rev-salon').textContent = state.provider.name;
    document.getElementById('rev-address').textContent = `${state.provider.address}, ${state.provider.city}`;
    document.getElementById('rev-service').textContent = `${state.service.name} (${state.service.duration})`;
    document.getElementById('rev-datetime').textContent = `${state.dateDisplay} at ${state.timeDisplay}`;
    document.getElementById('rev-client').textContent = `${document.getElementById('customer_name').value} (${document.getElementById('customer_phone').value})`;
    document.getElementById('rev-price').textContent = state.service.price_formatted;
}

async function submitBooking() {
    const btn = document.getElementById('btn-next');
    const errBox = document.getElementById('booking-error-box');
    errBox.classList.add('hidden');
    btn.disabled = true;
    btn.textContent = 'Confirming...';

    try {
        const res = await fetch(`{{ route('booking.store') }}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                service_id: state.service.id,
                customer_name: document.getElementById('customer_name').value.trim(),
                customer_email: document.getElementById('customer_email').value.trim(),
                customer_phone: document.getElementById('customer_phone').value.trim(),
                booking_date: state.date,
                booking_time: state.time,
                notes: document.getElementById('notes').value.trim(),
            }),
        });

        const data = await res.json();
        if (!res.ok || !data.success) {
            const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Could not complete booking.');
            errBox.textContent = firstErr;
            errBox.classList.remove('hidden');
            btn.disabled = false;
            btn.textContent = 'Confirm Booking →';
            return;
        }

        document.querySelectorAll('.lp-panel').forEach(p => p.classList.add('hidden'));
        document.getElementById('wizard-footer').classList.add('hidden');
        document.getElementById('step-confirmed').classList.remove('hidden');
        document.getElementById('conf-ref').textContent = data.booking.reference;
        document.getElementById('conf-salon').textContent = data.booking.provider;
        document.getElementById('conf-service').textContent = data.booking.service;
        document.getElementById('conf-when').textContent = `${data.booking.date} • ${data.booking.time}`;
        document.getElementById('conf-price').textContent = data.booking.price;
        document.getElementById('conf-track-link').href = `{{ route('booking.my-bookings') }}?reference=${encodeURIComponent(data.booking.reference)}`;
    } catch {
        errBox.textContent = 'Network error. Please try again.';
        errBox.classList.remove('hidden');
        btn.disabled = false;
        btn.textContent = 'Confirm Booking →';
    }
}
</script>
@endpush
