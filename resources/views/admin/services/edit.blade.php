@extends('layouts.admin')

@section('title', 'Edit ' . $service->name)
@section('page-title', 'Edit Service')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.services.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline mb-1.5">
            ← Back to Services Catalog
        </a>
        <div class="flex items-center gap-2.5">
            <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">{{ $service->name }}</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-semibold rounded-md border {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                {{ $service->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.services.update', $service) }}">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        <!-- Main Details -->
        <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-5 space-y-4">
            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 m-0">Service Information</h2>

            <div>
                <label for="provider_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Service Provider *</label>
                <select id="provider_id" name="provider_id" required
                        class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    <option value="">Select a provider</option>
                    @foreach($providers as $provider)
                        <option value="{{ $provider->id }}" {{ old('provider_id', $service->provider_id) == $provider->id ? 'selected' : '' }}>
                            {{ $provider->name }} ({{ $provider->district ?? $provider->city }})
                        </option>
                    @endforeach
                </select>
                @error('provider_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Service Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $service->name) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Category *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        <option value="">Select a category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $service->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">Description *</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">{{ old('description', $service->description) }}</textarea>
                @error('description') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Pricing, Display & Status -->
        <div class="space-y-5">
            <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 m-0">Pricing & Duration</h2>

                <div>
                    <label for="price_rwf" class="block text-xs font-semibold text-slate-700 mb-1.5">Price (RWF) *</label>
                    <input type="number" id="price_rwf" name="price_rwf" value="{{ old('price_rwf', $service->price_rwf) }}" required min="0" step="0.01"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('price_rwf') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="duration_minutes" class="block text-xs font-semibold text-slate-700 mb-1.5">Duration (minutes) *</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', $service->duration_minutes) }}" required min="1"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('duration_minutes') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
                <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 m-0">Display & Status</h2>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="icon" class="block text-xs font-semibold text-slate-700 mb-1.5">Icon</label>
                        <select id="icon" name="icon"
                                class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            <option value="">Default</option>
                            @foreach(['scissors', 'sparkles', 'star', 'heart', 'eye', 'hand', 'pencil', 'leaf', 'plus', 'bolt'] as $iconOption)
                                <option value="{{ $iconOption }}" {{ old('icon', $service->icon) == $iconOption ? 'selected' : '' }}>{{ ucfirst($iconOption) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="sort_order" class="block text-xs font-semibold text-slate-700 mb-1.5">Sort Order</label>
                        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}" min="0"
                               class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-900 tabular-nums focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    </div>
                </div>

                <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $service->is_active) ? 'checked' : '' }}
                           class="mt-0.5 rounded border-slate-300 text-[#0f2557]">
                    <div>
                        <span class="block text-xs font-semibold text-slate-800">Active</span>
                        <span class="block text-[11px] text-slate-500">Visible to clients for booking</span>
                    </div>
                </label>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <a href="{{ route('admin.services.index') }}"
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
