@extends('layouts.app')

@section('title', $provider->name . ' - IHURIRO')
@section('description', $provider->description ?? 'Book beauty & wellness services at ' . $provider->name)

@section('content')
<section class="bg-[#0f2557] text-white pt-28 pb-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <a href="{{ route('providers.index') }}" class="inline-flex items-center gap-1.5 text-sm text-blue-200 hover:text-white mb-6">
            ← All Salons
        </a>

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="flex items-center gap-3 mb-3">
                    @if($provider->district)
                        <span class="px-3 py-1 rounded-full bg-white/10 text-blue-100 text-xs font-semibold">
                            {{ $provider->district }}, {{ $provider->city }}
                        </span>
                    @endif
                    <span class="px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-200 text-xs font-semibold">
                        Open {{ \Carbon\Carbon::parse($provider->opening_time)->format('g:i A') }} – {{ \Carbon\Carbon::parse($provider->closing_time)->format('g:i A') }}
                    </span>
                </div>
                <h1 class="font-display text-3xl sm:text-5xl font-bold mb-3">{{ $provider->name }}</h1>
                <p class="text-blue-100 max-w-2xl mb-4">{{ $provider->description }}</p>
                <div class="flex flex-wrap gap-4 text-sm text-blue-200">
                    <span>📍 {{ $provider->address }}, {{ $provider->city }}</span>
                    @if($provider->phone)
                        <span>📞 {{ $provider->phone }}</span>
                    @endif
                </div>
            </div>

            <div class="shrink-0">
                <a href="{{ route('booking.create', ['provider' => $provider->slug]) }}"
                   class="inline-flex items-center gap-2 px-7 py-4 bg-white text-[#0f2557] rounded-xl font-bold hover:bg-blue-50 transition-all shadow-lg">
                    Book at {{ $provider->name }}
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-[#fafafc] min-h-[60vh]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="font-display text-2xl font-bold text-[#0f2557] mb-8">Services & Pricing</h2>

        @forelse($services as $category => $categoryServices)
            <div class="mb-10">
                <h3 class="font-display text-lg font-bold text-[#0f2557] mb-4 pb-2 border-b border-slate-200">
                    {{ $categoryLabels[$category] ?? ucfirst($category) }}
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($categoryServices as $service)
                        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:shadow-lg transition-all flex flex-col">
                            <div class="flex items-start justify-between mb-3">
                                <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#0f2557] flex items-center justify-center">
                                    @include('components.service-icon', ['icon' => $service->icon])
                                </div>
                                <span class="text-xs text-slate-500 font-medium">{{ $service->formatted_duration }}</span>
                            </div>
                            <h4 class="font-bold text-[#0f2557] text-lg mb-2">{{ $service->name }}</h4>
                            <p class="text-sm text-slate-500 mb-5 flex-1">{{ $service->description }}</p>
                            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                                <span class="font-display font-bold text-lg text-[#0f2557] price-display"
                                      data-rwf="{{ $service->price_rwf }}"
                                      data-usd="{{ $service->price_usd }}">
                                    {{ $service->formatted_price_rwf }}
                                </span>
                                <a href="{{ route('booking.create', ['service' => $service->slug]) }}"
                                   class="px-4 py-2 rounded-xl bg-[#0f2557] text-white text-xs font-semibold hover:bg-[#1a3a7a] transition-colors">
                                    Book Now
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-12 text-center border border-slate-100">
                <p class="text-slate-500">This salon has not listed any active services yet.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection
