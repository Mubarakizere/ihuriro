@extends('layouts.app')

@section('title', 'Salons Near You - IHURIRO')
@section('description', 'Find nearby beauty salons and wellness providers across Rwanda, compare prices, and book your appointment.')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
</style>
@endpush

@section('content')
<!-- Editorial Header + Integrated Search -->
<section class="relative bg-[#0d1526] text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="/images/categories/hair.png" alt="IHURIRO Salons" class="w-full h-full object-cover opacity-20">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(13,21,38,0.96) 0%, rgba(15,37,87,0.85) 100%);"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="max-w-2xl mb-8">
            <h1 class="font-serif-display text-3xl sm:text-5xl font-semibold text-white mb-3">
                Salons <span class="text-[#d8b467]">Near You</span>
            </h1>
            <p class="text-sm sm:text-base text-slate-300 leading-relaxed m-0">
                Use your location to sort partner salons by distance, or browse any studio across Rwanda to compare services and prices.
            </p>
        </div>

        <!-- Search & GPS Bar -->
        <form method="GET" action="{{ route('providers.index') }}" id="salon-filter-form"
              class="bg-white/95 backdrop-blur p-2 rounded-xl shadow-xl flex flex-col md:flex-row gap-2 max-w-4xl">
            <input type="hidden" name="lat" id="lat-input" value="{{ $lat ?? '' }}">
            <input type="hidden" name="lng" id="lng-input" value="{{ $lng ?? '' }}">

            <div class="relative flex-1">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search salon name, street, or district..."
                       class="w-full pl-10 pr-3 py-2.5 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
            </div>

            <select name="district" onchange="this.form.submit()"
                    class="px-3.5 py-2.5 bg-slate-100 rounded-lg text-xs font-semibold text-slate-700 border-none focus:outline-none cursor-pointer">
                <option value="">All Districts</option>
                @foreach($districts as $district)
                    <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="button" onclick="useMyLocation()" id="geo-btn"
                        class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer border-none shrink-0
                        {{ $lat !== null ? 'bg-emerald-600 text-white' : 'bg-slate-100 hover:bg-slate-200 text-[#0f2557]' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span id="geo-btn-text">{{ $lat !== null ? 'Sorted by Nearest' : 'Use My Location' }}</span>
                </button>

                <button type="submit"
                        class="px-5 py-2.5 bg-[#c59b49] hover:bg-[#b58b3a] text-white text-xs font-bold tracking-wider uppercase rounded-lg border-none cursor-pointer shrink-0 transition-colors">
                    Search
                </button>
            </div>
        </form>
    </div>
</section>

<!-- District Pills + Results -->
<section class="py-12 bg-[#f8fafc] min-h-[65vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Quick District Bar & Counter -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex flex-wrap items-center gap-1.5">
                <a href="{{ route('providers.index', request()->except('district')) }}"
                   class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
                   {{ !request('district') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    All Locations
                </a>
                @foreach($districts as $district)
                    <a href="{{ route('providers.index', array_merge(request()->all(), ['district' => $district])) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
                       {{ request('district') === $district ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                        {{ $district }}
                    </a>
                @endforeach
                @if(request()->hasAny(['search', 'district', 'lat', 'lng']))
                    <a href="{{ route('providers.index') }}" class="px-2.5 py-1.5 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline">
                        Reset
                    </a>
                @endif
            </div>

            <span class="text-xs font-medium text-slate-500 tabular-nums">
                {{ $providers->count() }} {{ Str::plural('salon', $providers->count()) }} {{ $lat !== null ? 'sorted by distance' : 'available' }}
            </span>
        </div>

        <!-- Salons Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($providers as $index => $provider)
                <div class="bg-white rounded-xl border border-slate-200 hover:border-[#0f2557]/40 hover:shadow-md transition-all p-6 flex flex-col">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-10 h-10 rounded-lg bg-[#0f2557] text-white flex items-center justify-center font-serif-display font-semibold text-sm shrink-0">
                            {{ strtoupper(substr($provider->name, 0, 2)) }}
                        </div>
                        <div class="flex flex-wrap gap-1.5 justify-end">
                            @if(isset($provider->distance_km))
                                <span class="px-2.5 py-1 text-[11px] font-semibold rounded-md {{ $index === 0 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-[#c59b49]/15 text-[#9a7322]' }}">
                                    {{ $index === 0 ? 'Nearest • ' : '' }}{{ number_format($provider->distance_km, 1) }} km
                                </span>
                            @endif
                            @if($provider->district)
                                <span class="px-2.5 py-1 text-[11px] font-medium rounded-md bg-slate-100 text-slate-600">
                                    {{ $provider->district }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <h2 class="font-display text-lg font-bold text-slate-900 mb-1.5">{{ $provider->name }}</h2>
                    <p class="text-xs text-slate-500 mb-5 line-clamp-2 flex-1 leading-relaxed">
                        {{ $provider->description ?? 'Professional beauty & wellness services.' }}
                    </p>

                    <div class="space-y-2 text-xs text-slate-600 mb-5 pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="truncate">{{ $provider->address }}, {{ $provider->city }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>{{ \Carbon\Carbon::parse($provider->opening_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($provider->closing_time)->format('g:i A') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="tabular-nums">{{ $provider->services_count }} {{ Str::plural('service', $provider->services_count) }} available</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('providers.show', $provider->slug) }}"
                           class="text-center py-2.5 px-3 rounded-lg border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 no-underline transition-colors">
                            View Prices
                        </a>
                        <a href="{{ route('booking.create', ['provider' => $provider->slug]) }}"
                           class="text-center py-2.5 px-3 rounded-lg bg-[#0f2557] text-white text-xs font-semibold hover:bg-[#1a3a7a] no-underline transition-colors">
                            Book Here
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-xl border border-slate-200">
                    <p class="text-sm text-slate-500 mb-3">No salons matched your search criteria.</p>
                    <a href="{{ route('providers.index') }}" class="text-xs font-semibold text-[#0f2557] hover:underline no-underline">View all salons →</a>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
function useMyLocation() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser. Please filter by district instead.');
        return;
    }

    const btnText = document.getElementById('geo-btn-text');
    btnText.textContent = 'Locating...';

    navigator.geolocation.getCurrentPosition(
        (position) => {
            document.getElementById('lat-input').value = position.coords.latitude.toFixed(7);
            document.getElementById('lng-input').value = position.coords.longitude.toFixed(7);
            document.getElementById('salon-filter-form').submit();
        },
        () => {
            btnText.textContent = 'Use My Location';
            alert('Unable to access your location. You can still filter salons by district.');
        },
        { enableHighAccuracy: true, timeout: 8000 }
    );
}
</script>
@endpush
