@extends('layouts.app')

@section('title', 'Services - IHURIRO')
@section('description', 'Explore beauty and wellness services across Rwanda and Kenya, compare salon prices, and book online.')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endpush

@section('content')
<!-- Editorial Header + Country/Location & Search -->
<section class="relative bg-[#0d1526] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="/images/categories/makeup.png" alt="IHURIRO Services" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(13,21,38,0.96) 0%, rgba(15,37,87,0.85) 100%);"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="max-w-2xl mb-8">
            <h1 class="font-serif-display text-3xl sm:text-5xl font-semibold text-white mb-3">
                Services &amp; <span class="text-[#d8b467]">Pricing</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed m-0">
                Browse treatments by country, city, or partner salon and book your preferred time slot.
            </p>
        </div>

        <!-- Country Selector Pills -->
        @if($countries->count() > 0)
            <div class="flex flex-wrap items-center gap-2 mb-5">
                <a href="{{ route('services.index', request()->except(['country_id', 'city_id'])) }}"
                   class="px-3.5 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
                   {{ !$selectedCountry && !$selectedCity ? 'bg-[#c59b49] text-white border-[#c59b49]' : 'bg-white/10 text-slate-200 border-white/15 hover:bg-white/20' }}">
                    All Countries
                </a>
                @foreach($countries as $country)
                    <a href="{{ route('services.index', array_merge(request()->except('city_id'), ['country_id' => $country->id])) }}"
                       class="px-3.5 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
                       {{ $selectedCountry && $selectedCountry->id === $country->id ? 'bg-[#c59b49] text-white border-[#c59b49]' : 'bg-white/10 text-slate-200 border-white/15 hover:bg-white/20' }}">
                        {{ $country->name }} ({{ $country->currency ?? 'RWF' }})
                    </a>
                @endforeach
            </div>

            <!-- City Pills if a Country is selected -->
            @if($selectedCountry && $selectedCountry->cities->count() > 0)
                <div class="flex flex-wrap items-center gap-1.5 mb-5">
                    <span class="text-[11px] uppercase tracking-wider text-slate-400 mr-1">City:</span>
                    <a href="{{ route('services.index', array_merge(request()->except('city_id'), ['country_id' => $selectedCountry->id])) }}"
                       class="px-2.5 py-1 rounded-md text-xs font-medium no-underline border transition-colors
                       {{ !$selectedCity ? 'bg-white text-[#0d1526] border-white' : 'bg-white/5 text-slate-300 border-white/15 hover:bg-white/15' }}">
                        All in {{ $selectedCountry->name }}
                    </a>
                    @foreach($selectedCountry->cities as $city)
                        <a href="{{ route('services.index', ['country_id' => $selectedCountry->id, 'city_id' => $city->id]) }}"
                           class="px-2.5 py-1 rounded-md text-xs font-medium no-underline border transition-colors
                           {{ $selectedCity && $selectedCity->id === $city->id ? 'bg-white text-[#0d1526] border-white' : 'bg-white/5 text-slate-300 border-white/15 hover:bg-white/15' }}">
                            {{ $city->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        @endif

        <!-- Search & Salon Filter Bar -->
        <div class="bg-white/95 backdrop-blur p-2 rounded-xl shadow-xl flex flex-col sm:flex-row gap-2 max-w-3xl">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="service-search" placeholder="Search services (e.g. Manicure, Lashes, Fade)..."
                       class="w-full pl-10 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
            </div>

            <form method="GET" action="{{ route('services.index') }}" class="sm:w-60">
                @if($selectedCountry) <input type="hidden" name="country_id" value="{{ $selectedCountry->id }}"> @endif
                @if($selectedCity) <input type="hidden" name="city_id" value="{{ $selectedCity->id }}"> @endif
                <select name="provider" onchange="this.form.submit()"
                        class="w-full px-3.5 py-2.5 bg-slate-100 rounded-lg text-xs font-semibold text-slate-700 border-none focus:outline-none cursor-pointer">
                    <option value="">All Salons</option>
                    @foreach($providers as $provider)
                        <option value="{{ $provider->slug }}" {{ $selectedProviderSlug === $provider->slug ? 'selected' : '' }}>
                            {{ $provider->name }} ({{ $provider->district ?? $provider->city }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>
</section>

<!-- Category Tabs + Services Grid -->
<section class="py-10 bg-[#f8fafc] min-h-[65vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Category Filter Bar -->
        <div class="flex items-center justify-between gap-4 mb-6 flex-wrap">
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 no-scrollbar" id="category-filters">
                <button type="button"
                        class="filter-pill active whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#0f2557] text-white border border-[#0f2557] cursor-pointer"
                        data-filter="all">
                    All
                </button>
                @foreach($services as $category => $categoryServices)
                    @php $label = $categoryLabels[$category] ?? ucfirst($category); @endphp
                    <button type="button"
                            class="filter-pill whitespace-nowrap px-3.5 py-1.5 rounded-lg text-xs font-medium bg-white text-slate-600 border border-slate-200 hover:border-[#0f2557] cursor-pointer"
                            data-filter="{{ $category }}">
                        {{ $label }} ({{ $categoryServices->count() }})
                    </button>
                @endforeach
            </div>

            <span class="text-xs font-medium text-slate-500 tabular-nums" id="results-count">
                Showing all services
            </span>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5" id="services-grid">
            @foreach($services as $category => $categoryServices)
                @foreach($categoryServices as $service)
                    @php
                        $displayPrice = $service->getPriceForCity($selectedCity);
                        $usdPrice = round($displayPrice / 1300, 2);
                    @endphp
                    <div class="service-card bg-white rounded-xl p-5 border border-slate-200 hover:border-[#0f2557]/40 hover:shadow-md transition-all flex flex-col"
                         data-name="{{ strtolower($service->name) }}"
                         data-category="{{ $category }}">

                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider rounded bg-slate-100 text-slate-600">
                                {{ $service->category?->name ?? ucfirst($category) }}
                            </span>
                            <span class="text-xs text-slate-400 tabular-nums">{{ $service->formatted_duration }}</span>
                        </div>

                        <h2 class="font-display font-bold text-base text-slate-900 mb-1.5 line-clamp-2">
                            <a href="{{ route('services.show', $service->slug) }}" class="text-slate-900 hover:text-[#0f2557] no-underline">
                                {{ $service->name }}
                            </a>
                        </h2>

                        @if($service->provider)
                            <p class="text-[11px] font-medium text-[#0f2557] mb-2 truncate">
                                {{ $service->provider->name }} • {{ $service->provider->district ?? $service->provider->city }}
                            </p>
                        @endif

                        <p class="text-xs text-slate-500 line-clamp-2 mb-4 flex-1 leading-relaxed">
                            {{ $service->description }}
                        </p>

                        <div class="pt-3.5 border-t border-slate-100 flex items-center justify-between gap-2 mt-auto">
                            <div class="font-display font-bold text-sm text-slate-900 tabular-nums">
                                @if($displayPrice > 0)
                                    @if($activeCurrency === 'RWF')
                                        <span class="price-display" data-rwf="{{ $displayPrice }}" data-usd="{{ $usdPrice }}">
                                            {{ number_format($displayPrice) }} RWF
                                        </span>
                                    @else
                                        <span>{{ number_format($displayPrice) }} {{ $activeCurrency }}</span>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-500 font-medium">Contact for price</span>
                                @endif
                            </div>

                            <a href="{{ route('booking.create', ['service' => $service->slug]) }}"
                               class="px-3 py-1.5 rounded-lg bg-[#0f2557] hover:bg-[#1a3a7a] text-white text-xs font-semibold no-underline transition-colors shrink-0">
                                Book
                            </a>
                        </div>
                    </div>
                @endforeach
            @endforeach
        </div>

        <!-- Empty State -->
        <div id="no-results" class="hidden text-center py-16 bg-white rounded-xl border border-slate-200 mt-4">
            <p class="text-sm text-slate-600 mb-3">No services matched your search or filter.</p>
            <button type="button" onclick="resetFilters()" class="text-xs font-semibold text-[#0f2557] hover:underline bg-transparent border-none cursor-pointer">
                Clear filters
            </button>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
const searchInput = document.getElementById('service-search');
const filterPills = document.querySelectorAll('.filter-pill');
const serviceCards = document.querySelectorAll('.service-card');
const resultsCount = document.getElementById('results-count');
const noResults = document.getElementById('no-results');
let activeCategory = '{{ request("category", "all") }}';

function applyServiceFilters() {
    const query = (searchInput?.value || '').toLowerCase().trim();
    let visible = 0;

    serviceCards.forEach(card => {
        const matchCat = activeCategory === 'all' || card.dataset.category === activeCategory;
        const matchName = !query || card.dataset.name.includes(query);
        const show = matchCat && matchName;
        card.style.display = show ? 'flex' : 'none';
        if (show) visible++;
    });

    if (resultsCount) {
        resultsCount.textContent = `${visible} ${visible === 1 ? 'service' : 'services'} shown`;
    }
    noResults?.classList.toggle('hidden', visible > 0);
}

filterPills.forEach(pill => {
    pill.addEventListener('click', () => {
        activeCategory = pill.dataset.filter;
        filterPills.forEach(p => {
            const isSel = p === pill;
            p.classList.toggle('bg-[#0f2557]', isSel);
            p.classList.toggle('text-white', isSel);
            p.classList.toggle('border-[#0f2557]', isSel);
            p.classList.toggle('bg-white', !isSel);
            p.classList.toggle('text-slate-600', !isSel);
            p.classList.toggle('border-slate-200', !isSel);
        });
        applyServiceFilters();
    });
});

searchInput?.addEventListener('input', applyServiceFilters);

function resetFilters() {
    if (searchInput) searchInput.value = '';
    activeCategory = 'all';
    document.querySelector('.filter-pill[data-filter="all"]')?.click();
}

document.addEventListener('DOMContentLoaded', () => {
    const initialPill = document.querySelector(`.filter-pill[data-filter="${activeCategory}"]`);
    if (initialPill && activeCategory !== 'all') {
        initialPill.click();
    } else {
        applyServiceFilters();
    }
});
</script>
@endpush
