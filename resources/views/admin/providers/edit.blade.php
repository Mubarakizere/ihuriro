@extends('layouts.admin')

@section('title', 'Edit ' . $provider->name)
@section('page-title', 'Edit Provider')

@section('content')
<!-- Top Bar -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.providers.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline mb-1.5">
            ← Back to Service Providers
        </a>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">{{ $provider->name }}</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-semibold rounded-md border {{ $provider->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $provider->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                {{ $provider->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
    </div>

    <a href="{{ route('providers.show', $provider->slug) }}" target="_blank"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 no-underline self-start sm:self-auto">
        <span>View Storefront</span>
        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
    </a>
</div>

<form method="POST" action="{{ route('admin.providers.update', $provider) }}">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Left Column: Business & Location -->
        <div class="lg:col-span-2 space-y-5">
            <!-- Salon Details -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Salon Details</h2>

                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Salon / Provider Name *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $provider->name) }}" required
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Description</label>
                        <textarea id="description" name="description" rows="3"
                                  class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">{{ old('description', $provider->description) }}</textarea>
                        @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs font-semibold text-slate-700 mb-1.5">Business Phone</label>
                            <input type="text" id="phone" name="phone" value="{{ old('phone', $provider->phone) }}"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('phone') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Booking Notification Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email', $provider->email) }}"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Location & Hours -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900 m-0">Location & Operating Hours</h2>
                    <button type="button" onclick="fillCurrentGps()"
                            class="text-xs font-semibold text-[#0f2557] hover:underline bg-transparent border-none cursor-pointer">
                        Use Current GPS
                    </button>
                </div>

                <div class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="sm:col-span-2">
                            <label for="address" class="block text-xs font-semibold text-slate-700 mb-1.5">Street Address *</label>
                            <input type="text" id="address" name="address" value="{{ old('address', $provider->address) }}" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('address') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="district" class="block text-xs font-semibold text-slate-700 mb-1.5">District</label>
                            <input type="text" id="district" name="district" value="{{ old('district', $provider->district) }}"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('district') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="city" class="block text-xs font-semibold text-slate-700 mb-1.5">City *</label>
                            <input type="text" id="city" name="city" value="{{ old('city', $provider->city) }}" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('city') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="latitude" class="block text-xs font-semibold text-slate-700 mb-1.5">Latitude (GPS)</label>
                            <input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', $provider->latitude) }}"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('latitude') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="longitude" class="block text-xs font-semibold text-slate-700 mb-1.5">Longitude (GPS)</label>
                            <input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', $provider->longitude) }}"
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('longitude') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="opening_time" class="block text-xs font-semibold text-slate-700 mb-1.5">Opening Time *</label>
                            <input type="time" id="opening_time" name="opening_time" value="{{ old('opening_time', substr($provider->opening_time, 0, 5)) }}" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('opening_time') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="closing_time" class="block text-xs font-semibold text-slate-700 mb-1.5">Closing Time *</label>
                            <input type="time" id="closing_time" name="closing_time" value="{{ old('closing_time', substr($provider->closing_time, 0, 5)) }}" required
                                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            @error('closing_time') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Account & Status -->
        <div class="space-y-5">
            <!-- Owner Account -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Owner Login Account</h2>

                <div class="space-y-4">
                    <div>
                        <label for="owner_name" class="block text-xs font-semibold text-slate-700 mb-1.5">Owner Full Name *</label>
                        <input type="text" id="owner_name" name="owner_name" value="{{ old('owner_name', $provider->user->name ?? '') }}" required
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        @error('owner_name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="owner_email" class="block text-xs font-semibold text-slate-700 mb-1.5">Login Email *</label>
                        <input type="email" id="owner_email" name="owner_email" value="{{ old('owner_email', $provider->user->email ?? '') }}" required
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        @error('owner_email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Reset Password</label>
                        <input type="password" id="password" name="password" minlength="6" placeholder="Leave blank to keep current"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <!-- Visibility & Status -->
            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-4 pb-3 border-b border-slate-100">Visibility & Status</h2>

                <div class="space-y-3">
                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $provider->is_active) ? 'checked' : '' }}
                               class="mt-0.5 rounded border-slate-300 text-[#0f2557]">
                        <div>
                            <span class="block text-xs font-semibold text-slate-800">Active</span>
                            <span class="block text-[11px] text-slate-500">Provider can log in and receive bookings</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-2.5 cursor-pointer">
                        <input type="checkbox" name="is_verified" value="1" {{ old('is_verified', $provider->is_verified) ? 'checked' : '' }}
                               class="mt-0.5 rounded border-slate-300 text-[#0f2557]">
                        <div>
                            <span class="block text-xs font-semibold text-slate-800">Verified</span>
                            <span class="block text-[11px] text-slate-500">Listed publicly on Salons & Booking pages</span>
                        </div>
                    </label>
                </div>

                <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <a href="{{ route('admin.providers.index') }}"
                       class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-4 py-2 text-xs font-semibold text-white bg-[#0f2557] border border-[#0f2557] rounded-lg hover:bg-[#1a3a7a] cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
function fillCurrentGps() {
    if (!navigator.geolocation) {
        alert('Geolocation is not supported by your browser.');
        return;
    }
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById('latitude').value = pos.coords.latitude.toFixed(7);
            document.getElementById('longitude').value = pos.coords.longitude.toFixed(7);
        },
        () => alert('Unable to retrieve your current GPS location.'),
        { enableHighAccuracy: true, timeout: 8000 }
    );
}
</script>
@endpush
