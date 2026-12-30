@extends('layouts.app')

@section('title', 'IHURIRO - Book Beauty & Wellness Salons Across Rwanda')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }

    @keyframes heroFadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes heroScaleIn {
        from { opacity: 0; transform: scale(0.97) translateY(12px); }
        to { opacity: 1; transform: scale(1) translateY(0); }
    }
    @keyframes kenBurns {
        0% { transform: scale(1); }
        100% { transform: scale(1.07); }
    }

    .hero-anim {
        opacity: 0;
        animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    .hero-anim-1 { animation-delay: 0.05s; }
    .hero-anim-2 { animation-delay: 0.14s; }
    .hero-anim-3 { animation-delay: 0.24s; }
    .hero-anim-4 { animation-delay: 0.34s; }
    .hero-anim-5 { animation-delay: 0.42s; }
    .hero-frame-anim {
        opacity: 0;
        animation: heroScaleIn 0.85s cubic-bezier(0.16, 1, 0.3, 1) 0.2s forwards;
    }
    .hero-slide-active img {
        animation: kenBurns 7s ease-out forwards;
    }
</style>
@endpush

@section('content')
<!-- 1. Hero Banner with Smooth Carousel & Quick Salon Finder -->
<section class="relative bg-[#0d1526] text-white overflow-hidden">
    <!-- Subtle Atmospheric Backdrop -->
    <div class="absolute inset-0 z-0">
        <img src="/images/categories/makeup.png" alt="IHURIRO Salons" class="w-full h-full object-cover opacity-15">
        <div class="absolute inset-0" style="background: radial-gradient(circle at 20% 25%, rgba(197,155,73,0.14), transparent 50%), linear-gradient(95deg, rgba(13,21,38,0.98) 0%, rgba(13,21,38,0.90) 55%, rgba(13,21,38,0.72) 100%);"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <!-- Left: Editorial Copy & Quick Finder -->
            <div class="lg:col-span-7">
                <div class="hero-anim hero-anim-1 inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#c59b49]/15 border border-[#c59b49]/30 text-[#d8b467] text-[11px] font-semibold tracking-widest uppercase mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#d8b467] animate-pulse"></span>
                    Rwanda Beauty &amp; Wellness Marketplace
                </div>

                <h1 class="hero-anim hero-anim-2 font-serif-display text-4xl sm:text-5xl lg:text-[54px] font-semibold leading-[1.12] text-white mb-5">
                    Discover &amp; Book Top Salons
                    <span class="relative inline-block text-[#d8b467]">
                        Near You
                        <span class="absolute left-0 -bottom-1 w-full h-[2px] bg-[#c59b49]/60 rounded-full"></span>
                    </span>
                </h1>

                <p class="hero-anim hero-anim-3 text-base text-slate-300 max-w-xl leading-relaxed mb-8">
                    Compare services and transparent RWF / USD prices across partner salons in Kigali, find the studio closest to you, and book your time slot online.
                </p>

                <!-- Quick Salon Search Bar -->
                <form method="GET" action="{{ route('providers.index') }}" id="hero-salon-form"
                      class="hero-anim hero-anim-4 bg-white/95 backdrop-blur p-2 rounded-xl shadow-xl flex flex-col sm:flex-row gap-2 max-w-xl mb-6 border border-white/20">
                    <input type="hidden" name="lat" id="hero-lat">
                    <input type="hidden" name="lng" id="hero-lng">
                    <input type="text" name="search" placeholder="Search salon name, district, or street..."
                           class="flex-1 px-3.5 py-2.5 bg-transparent text-sm text-slate-900 placeholder-slate-400 focus:outline-none">
                    <div class="flex gap-2">
                        <button type="button" onclick="heroUseLocation()"
                                title="Find salons nearest to my GPS location"
                                class="px-3.5 py-2.5 bg-slate-100 hover:bg-slate-200 text-[#0f2557] text-xs font-semibold rounded-lg border-none cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span id="hero-geo-label">Near Me</span>
                        </button>
                        <button type="submit"
                                class="px-5 py-2.5 bg-[#c59b49] hover:bg-[#b58b3a] text-white text-xs font-bold tracking-wider uppercase rounded-lg border-none cursor-pointer shrink-0 transition-all hover:shadow-md">
                            Find Salons
                        </button>
                    </div>
                </form>

                <div class="hero-anim hero-anim-5 flex flex-wrap items-center gap-6 text-xs text-slate-300">
                    <a href="{{ route('services.index') }}" class="text-white font-semibold hover:text-[#d8b467] no-underline transition-colors">
                        Browse All Services →
                    </a>
                    <a href="{{ route('booking.create') }}" class="text-slate-300 hover:text-white no-underline transition-colors">
                        Direct Appointment Booking →
                    </a>
                </div>
            </div>

            <!-- Right: Animated Editorial Carousel Frame -->
            <div class="hidden lg:block lg:col-span-5 hero-frame-anim">
                <div class="relative rounded-2xl overflow-hidden border border-white/15 shadow-2xl aspect-[4/5] bg-[#0a1628]" id="hero-showcase">
                    @foreach([
                        ['img' => '/images/categories/hair.png', 'tag' => 'Hair & Styling', 'title' => 'Signature Cuts, Braids & Treatments'],
                        ['img' => '/images/categories/makeup.png', 'tag' => 'Makeup Artistry', 'title' => 'Bridal & Editorial Glam'],
                        ['img' => '/images/categories/lashes.png', 'tag' => 'Lash Studio', 'title' => 'Classic, Hybrid & Volume Lashes'],
                        ['img' => '/images/categories/nails.png', 'tag' => 'Nail Care', 'title' => 'Gel Manicure & Luxury Pedicure'],
                    ] as $idx => $slide)
                        <div class="hero-showcase-slide absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $idx === 0 ? 'opacity-100 hero-slide-active z-10' : 'opacity-0 z-0' }}">
                            <img src="{{ $slide['img'] }}" alt="{{ $slide['tag'] }}" class="w-full h-full object-cover">
                            <div class="absolute inset-x-0 bottom-0 p-6 bg-gradient-to-t from-[#0d1526] via-[#0d1526]/75 to-transparent">
                                <p class="text-[11px] font-semibold uppercase tracking-widest text-[#d8b467] m-0">{{ $slide['tag'] }}</p>
                                <p class="font-serif-display text-lg font-medium text-white m-0 mt-1">{{ $slide['title'] }}</p>
                            </div>
                        </div>
                    @endforeach

                    <!-- Slide Indicators -->
                    <div class="absolute top-4 left-4 right-4 z-20 flex gap-1.5" id="hero-indicators">
                        @for($i = 0; $i < 4; $i++)
                            <button type="button" onclick="setHeroSlide({{ $i }})"
                                    class="hero-dot h-1 flex-1 rounded-full border-none cursor-pointer transition-all {{ $i === 0 ? 'bg-[#d8b467]' : 'bg-white/30' }}"></button>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Partner Salons Near You (Primary Marketplace Section) -->
@if($providers->count() > 0)
<section class="py-16 sm:py-20 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#b88933] mb-1.5">Partner Salons</p>
                <h2 class="font-serif-display text-3xl sm:text-4xl font-semibold text-slate-900 m-0">Choose Your Preferred Salon</h2>
            </div>
            <a href="{{ route('providers.index') }}"
               class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0f2557] hover:underline no-underline self-start sm:self-auto">
                View all salons &amp; distances →
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($providers as $provider)
                <div class="bg-white rounded-xl p-6 border border-slate-200 hover:border-[#0f2557]/40 hover:shadow-md transition-all flex flex-col">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <span class="px-2.5 py-1 rounded-md bg-slate-100 text-slate-700 text-[11px] font-semibold">
                            {{ $provider->district ?? $provider->city }}
                        </span>
                        <span class="text-xs text-slate-400 tabular-nums">{{ $provider->services_count }} {{ Str::plural('service', $provider->services_count) }}</span>
                    </div>

                    <h3 class="font-display text-lg font-bold text-slate-900 mb-1.5">{{ $provider->name }}</h3>
                    <p class="text-xs text-slate-500 mb-4 line-clamp-2 flex-1 leading-relaxed">
                        {{ $provider->description ?? 'Professional beauty & wellness services.' }}
                    </p>

                    <div class="text-xs text-slate-500 space-y-1 mb-5 pt-3 border-t border-slate-100">
                        <div class="truncate">{{ $provider->address }}, {{ $provider->city }}</div>
                        <div>Open {{ \Carbon\Carbon::parse($provider->opening_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($provider->closing_time)->format('g:i A') }}</div>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('providers.show', $provider->slug) }}"
                           class="text-center py-2 px-3 rounded-lg border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 no-underline transition-colors">
                            View Prices
                        </a>
                        <a href="{{ route('booking.create', ['provider' => $provider->slug]) }}"
                           class="text-center py-2 px-3 rounded-lg bg-[#0f2557] text-white text-xs font-semibold hover:bg-[#1a3a7a] no-underline transition-colors">
                            Book Here
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 3. Browse by Treatment Category -->
<section class="py-16 sm:py-20 bg-[#f8fafc] border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-semibold uppercase tracking-widest text-[#b88933] mb-1.5">Treatments</p>
                <h2 class="font-serif-display text-3xl sm:text-4xl font-semibold text-slate-900 m-0">Browse by Category</h2>
            </div>
            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-[#0f2557] hover:underline no-underline self-start sm:self-auto">
                Explore full catalog →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach([
                ['slug' => 'makeup', 'name' => 'Makeup', 'img' => '/images/categories/makeup.png'],
                ['slug' => 'hair', 'name' => 'Hair', 'img' => '/images/categories/hair.png'],
                ['slug' => 'lashes', 'name' => 'Lashes', 'img' => '/images/categories/lashes.png'],
                ['slug' => 'nails', 'name' => 'Nails', 'img' => '/images/categories/nails.png'],
                ['slug' => 'tattoo', 'name' => 'Body Art', 'img' => '/images/categories/tattoo.png'],
                ['slug' => 'piercing', 'name' => 'Piercing', 'img' => '/images/categories/piercing.png'],
            ] as $cat)
                <a href="{{ route('services.index', ['category' => $cat['slug']]) }}"
                   class="group relative overflow-hidden rounded-xl aspect-[3/4] bg-slate-900 no-underline">
                    <img src="{{ $cat['img'] }}" alt="{{ $cat['name'] }}"
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0d1526]/90 via-[#0d1526]/20 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-4">
                        <h3 class="font-display text-base font-bold text-white m-0">{{ $cat['name'] }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. How It Works (Clean 3-Step Flow) -->
<section class="py-16 sm:py-20 bg-white border-b border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-xl mb-12">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#b88933] mb-1.5">How It Works</p>
            <h2 class="font-serif-display text-3xl font-semibold text-slate-900 m-0">Three simple steps to your next appointment</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="p-6 rounded-xl bg-[#f8fafc] border border-slate-200/80">
                <span class="font-serif-display text-2xl font-bold text-[#c59b49]">01</span>
                <h3 class="font-display text-lg font-bold text-slate-900 mt-3 mb-2">Pick a Salon Near You</h3>
                <p class="text-xs text-slate-600 leading-relaxed m-0">
                    Use GPS to sort salons by distance or browse any partner across Kigali and compare their service prices.
                </p>
            </div>
            <div class="p-6 rounded-xl bg-[#f8fafc] border border-slate-200/80">
                <span class="font-serif-display text-2xl font-bold text-[#c59b49]">02</span>
                <h3 class="font-display text-lg font-bold text-slate-900 mt-3 mb-2">Choose Service &amp; Time</h3>
                <p class="text-xs text-slate-600 leading-relaxed m-0">
                    Select your treatment and pick an available 30-minute time slot tailored to that salon's schedule.
                </p>
            </div>
            <div class="p-6 rounded-xl bg-[#f8fafc] border border-slate-200/80">
                <span class="font-serif-display text-2xl font-bold text-[#c59b49]">03</span>
                <h3 class="font-display text-lg font-bold text-slate-900 mt-3 mb-2">Instant Confirmation</h3>
                <p class="text-xs text-slate-600 leading-relaxed m-0">
                    Receive your booking reference via email immediately and track or manage it anytime under My Bookings.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- 5. Client Testimonials -->
@if($testimonials->count() > 0)
<section class="py-16 sm:py-20 bg-[#f8fafc]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#b88933] mb-1.5">Client Reviews</p>
            <h2 class="font-serif-display text-3xl font-semibold text-slate-900 m-0">What Our Clients Say</h2>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach($testimonials->take(3) as $testimonial)
                <div class="bg-white rounded-xl p-6 border border-slate-200 flex flex-col justify-between">
                    <div>
                        <div class="flex gap-0.5 text-[#c59b49] mb-4 text-sm">
                            @for($i = 0; $i < $testimonial->rating; $i++) ★ @endfor
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed mb-6">"{{ $testimonial->comment }}"</p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-slate-100">
                        <div class="w-9 h-9 rounded-full bg-[#0f2557] text-white flex items-center justify-center text-xs font-bold shrink-0">
                            {{ $testimonial->initials }}
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-900">{{ $testimonial->name }}</div>
                            <div class="text-[11px] text-slate-400">{{ $testimonial->location }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- 6. Clean Bottom CTA -->
<section class="py-16 bg-[#0d1526] text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
        <div>
            <h2 class="font-serif-display text-2xl sm:text-3xl font-semibold text-white mb-2">Ready for your next appointment?</h2>
            <p class="text-sm text-slate-300 m-0">Book online in under 2 minutes or call +250 780 159 059.</p>
        </div>
        <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
            <a href="{{ route('providers.index') }}"
               class="px-5 py-3 rounded-lg border border-white/20 text-white text-xs font-semibold hover:bg-white/10 no-underline transition-colors">
                Find a Salon
            </a>
            <a href="{{ route('booking.create') }}"
               class="px-6 py-3 rounded-lg bg-[#c59b49] hover:bg-[#b58b3a] text-white text-xs font-bold tracking-wider uppercase no-underline transition-colors">
                Book Appointment
            </a>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let currentHeroSlide = 0;
const heroSlides = document.querySelectorAll('.hero-showcase-slide');
const heroDots = document.querySelectorAll('.hero-dot');

function setHeroSlide(index) {
    if (heroSlides.length === 0) return;
    heroSlides.forEach((slide, i) => {
        const active = i === index;
        slide.classList.toggle('opacity-100', active);
        slide.classList.toggle('hero-slide-active', active);
        slide.classList.toggle('z-10', active);
        slide.classList.toggle('opacity-0', !active);
        slide.classList.toggle('z-0', !active);
    });
    heroDots.forEach((dot, i) => {
        dot.classList.toggle('bg-[#d8b467]', i === index);
        dot.classList.toggle('bg-white/30', i !== index);
    });
    currentHeroSlide = index;
}

if (heroSlides.length > 1) {
    setInterval(() => {
        setHeroSlide((currentHeroSlide + 1) % heroSlides.length);
    }, 5500);
}

function heroUseLocation() {
    if (!navigator.geolocation) {
        window.location.href = "{{ route('providers.index') }}";
        return;
    }
    const label = document.getElementById('hero-geo-label');
    label.textContent = 'Locating...';
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('hero-lat').value = pos.coords.latitude.toFixed(7);
            document.getElementById('hero-lng').value = pos.coords.longitude.toFixed(7);
            document.getElementById('hero-salon-form').submit();
        },
        () => {
            label.textContent = 'Near Me';
            window.location.href = "{{ route('providers.index') }}";
        },
        { enableHighAccuracy: true, timeout: 8000 }
    );
}
</script>
@endpush
