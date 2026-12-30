@extends('layouts.app')

@section('title', 'Salons Near You - IHURIRO')
@section('description', 'Find nearby beauty salons and wellness providers across Rwanda, compare prices, and book your appointment.')

@section('content')
<!-- Hero -->
<section class="relative pt-28 pb-14 bg-[#0f2557] text-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <h1 class="font-display text-4xl sm:text-5xl font-bold mb-4">Find a Salon Near You</h1>
        <p class="text-blue-100 text-lg max-w-2xl mx-auto">
            Use your location to discover nearby salons, or browse all partner locations across Rwanda and choose the one that fits you best.
        </p>
    </div>
</section>

<!-- Search & Location Filter Bar -->
<div class="sticky top-20 z-30 bg-white/95 backdrop-blur-xl border-b border-slate-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
        <form method="GET" action="{{ route('providers.index') }}" id="salon-filter-form" class="flex flex-wrap gap-3 items-center">
            @if($lat !== null && $lng !== null)
                <input type="hidden" name="lat" id="lat-input" value="{{ $lat }}">
                <input type="hidden" name="lng" id="lng-input" value="{{ $lng }}">
            @else
                <input type="hidden" name="lat" id="lat-input">
                <input type="hidden" name="lng" id="lng-input">
            @endif

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search salon name or street..."
                   class="flex-1 min-w-[200px] px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-full text-sm focus:outline-none focus:border-[#0f2557]">

            <select name="district" onchange="this.form.submit()" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-full text-sm focus:outline-none">
                <option value="">All Districts</option>
                @foreach($districts as $district)
                    <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
                @endforeach
            </select>

            <button type="button" onclick="useMyLocation()" id="geo-btn"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold transition-all cursor-pointer border
                    {{ $lat !== null ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-[#0f2557] text-white border-[#0f2557] hover:bg-[#1a3a7a]' }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span id="geo-btn-text">{{ $lat !== null ? 'Sorted by Nearest' : 'Use My Location' }}</span>
            </button>

            <button type="submit" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-full border border-slate-200 cursor-pointer">
                Search
            </button>

            @if(request()->hasAny(['search', 'district', 'lat', 'lng']))
                <a href="{{ route('providers.index') }}" class="text-sm text-slate-500 hover:text-[#0f2557] px-2">Reset</a>
            @endif
        </form>
    </div>
</div>

<!-- Salons Grid -->
<section class="py-12 bg-[#fafafc] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-display text-xl font-bold text-[#0f2557]">
                {{ $lat !== null ? 'Salons Nearest to You' : 'All Partner Salons' }}
            </h2>
            <span class="text-sm text-slate-500">{{ $providers->count() }} {{ Str::plural('salon', $providers->count()) }}</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($providers as $index => $provider)
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl transition-all p-6 flex flex-col">
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-[#0f2557] text-white flex items-center justify-center font-display font-bold text-lg shrink-0">
                            {{ strtoupper(substr($provider->name, 0, 2)) }}
                        </div>
                        <div class="flex flex-wrap gap-1.5 justify-end">
                            @if(isset($provider->distance_km))
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $index === 0 ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-50 text-[#0f2557]' }}">
                                    {{ $index === 0 ? 'Nearest • ' : '' }}{{ number_format($provider->distance_km, 1) }} km away
                                </span>
                            @endif
                            @if($provider->district)
                                <span class="px-2.5 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-600">
                                    {{ $provider->district }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <h3 class="font-display text-xl font-bold text-[#0f2557] mb-2">{{ $provider->name }}</h3>
                    <p class="text-sm text-slate-500 mb-4 line-clamp-2 flex-1">
                        {{ $provider->description ?? 'Professional beauty & wellness services.' }}
                    </p>

                    <div class="space-y-2 text-xs text-slate-600 mb-6 pt-4 border-t border-slate-100">
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span>{{ $provider->address }}, {{ $provider->city }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Open {{ \Carbon\Carbon::parse($provider->opening_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($provider->closing_time)->format('g:i A') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <span>{{ $provider->services_count }} {{ Str::plural('service', $provider->services_count) }} available</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('providers.show', $provider->slug) }}"
                           class="text-center py-2.5 px-3 rounded-xl border border-[#0f2557] text-[#0f2557] text-sm font-semibold hover:bg-blue-50 transition-colors">
                            View Services
                        </a>
                        <a href="{{ route('booking.create', ['provider' => $provider->slug]) }}"
                           class="text-center py-2.5 px-3 rounded-xl bg-[#0f2557] text-white text-sm font-semibold hover:bg-[#1a3a7a] transition-colors">
                            Book Here
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-slate-100">
                    <p class="text-slate-500">No salons matched your search criteria.</p>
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
