@extends('layouts.provider')

@section('title', 'Salon Profile')
@section('page-title', 'Salon Profile & Location')

@section('content')
<div class="max-w-3xl">
    <div class="content-card p-6 lg:p-8">
        <h2 class="text-xl font-bold text-[#0f2557] mb-6" style="font-family: 'Outfit', sans-serif;">Business Details & Location</h2>

        <form method="POST" action="{{ route('provider.profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-5">
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Salon Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $provider->name) }}" required
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">{{ old('description', $provider->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label for="phone" class="block text-sm font-semibold text-slate-700 mb-2">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $provider->phone) }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">Booking Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $provider->email) }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                <div class="sm:col-span-2">
                    <label for="address" class="block text-sm font-semibold text-slate-700 mb-2">Address *</label>
                    <input type="text" id="address" name="address" value="{{ old('address', $provider->address) }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="district" class="block text-sm font-semibold text-slate-700 mb-2">District</label>
                    <input type="text" id="district" name="district" value="{{ old('district', $provider->district) }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-5">
                <div>
                    <label for="city" class="block text-sm font-semibold text-slate-700 mb-2">City *</label>
                    <input type="text" id="city" name="city" value="{{ old('city', $provider->city) }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="latitude" class="block text-sm font-semibold text-slate-700 mb-2">Latitude</label>
                    <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', $provider->latitude) }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="longitude" class="block text-sm font-semibold text-slate-700 mb-2">Longitude</label>
                    <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', $provider->longitude) }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                <div>
                    <label for="opening_time" class="block text-sm font-semibold text-slate-700 mb-2">Opening Time *</label>
                    <input type="time" id="opening_time" name="opening_time" value="{{ old('opening_time', substr($provider->opening_time, 0, 5)) }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="closing_time" class="block text-sm font-semibold text-slate-700 mb-2">Closing Time *</label>
                    <input type="time" id="closing_time" name="closing_time" value="{{ old('closing_time', substr($provider->closing_time, 0, 5)) }}" required
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <button type="submit" class="px-6 py-3 bg-[#0f2557] text-white text-sm font-semibold rounded-xl border-none cursor-pointer">
                Save Profile
            </button>
        </form>
    </div>
</div>
@endsection
