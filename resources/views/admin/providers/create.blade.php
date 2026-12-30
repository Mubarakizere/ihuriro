@extends('layouts.admin')

@section('title', 'Add Provider')
@section('page-title', 'Add Service Provider')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.providers.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-[#0f2557] mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Providers
    </a>

    <div class="content-card p-6 lg:p-8">
        <form method="POST" action="{{ route('admin.providers.store') }}">
            @csrf

            <h2 class="text-lg font-bold text-[#0f2557] mb-4" style="font-family: 'Outfit', sans-serif;">Owner Login Account</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6 pb-6 border-b border-slate-100">
                <div>
                    <label for="owner_name" class="block text-sm font-semibold text-slate-700 mb-2">Owner Full Name *</label>
                    <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
                    @error('owner_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="owner_email" class="block text-sm font-semibold text-slate-700 mb-2">Login Email *</label>
                    <input type="email" id="owner_email" name="owner_email" value="{{ old('owner_email') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
                    @error('owner_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">Initial Password *</label>
                    <input type="password" id="password" name="password" required minlength="6"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="Minimum 6 characters">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-lg font-bold text-[#0f2557] mb-4" style="font-family: 'Outfit', sans-serif;">Salon / Business Details</h2>
            <div class="mb-5">
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Salon / Provider Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                       placeholder="e.g. Kigali Glow Studio">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Business Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="+250 788 000 000">
                    @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Booking Notification Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="Defaults to owner email if blank">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <h2 class="text-lg font-bold text-[#0f2557] mb-4 mt-6" style="font-family: 'Outfit', sans-serif;">Location & Hours</h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Street Address *</label>
                    <input type="text" id="address" name="address" value="{{ old('address') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="e.g. KG 14 Ave, Kimihurura">
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="district" class="block text-sm font-semibold text-slate-700 mb-2">District</label>
                    <input type="text" id="district" name="district" value="{{ old('district') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="e.g. Gasabo">
                    @error('district') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                <div>
                    <label for="city" class="block text-sm font-semibold text-slate-700 mb-2">City *</label>
                    <input type="text" id="city" name="city" value="{{ old('city', 'Kigali') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
                    @error('city') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-slate-700 mb-2">Latitude (GPS)</label>
                    <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="-1.9536">
                    @error('latitude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-slate-700 mb-2">Longitude (GPS)</label>
                    <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]"
                           placeholder="30.0919">
                    @error('longitude') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                <div>
                    <label for="opening_time" class="block text-sm font-semibold text-slate-700 mb-2">Opening Time *</label>
                    <input type="time" id="opening_time" name="opening_time" value="{{ old('opening_time', '08:00') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
                    @error('opening_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="closing_time" class="block text-sm font-semibold text-slate-700 mb-2">Closing Time *</label>
                    <input type="time" id="closing_time" name="closing_time" value="{{ old('closing_time', '18:00') }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
                    @error('closing_time') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex flex-wrap gap-6 mb-8">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-[#0f2557]">
                    <span class="text-sm font-medium text-slate-700">Active (can login & accept bookings)</span>
                </label>
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', true) ? 'checked' : '' }} class="rounded text-[#0f2557]">
                    <span class="text-sm font-medium text-slate-700">Verified Provider</span>
                </label>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" class="px-6 py-3 bg-[#0f2557] text-white text-sm font-semibold rounded-xl hover:bg-[#1a3a7a] border-none cursor-pointer">
                    Create Provider
                </button>
                <a href="{{ route('admin.providers.index') }}" class="px-6 py-3 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
