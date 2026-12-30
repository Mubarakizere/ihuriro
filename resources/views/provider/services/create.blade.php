@extends('layouts.provider')

@section('title', 'Add Service')
@section('page-title', 'Add New Service')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('provider.services.index') }}" class="inline-flex items-center gap-1 text-sm text-slate-500 hover:text-[#0f2557] mb-6">
        ← Back to My Services
    </a>

    <div class="content-card p-6 lg:p-8">
        <form method="POST" action="{{ route('provider.services.store') }}">
            @csrf
            <div class="mb-5">
                <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Service Name *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required
                       class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="category_id" class="block text-sm font-semibold text-slate-700 mb-2">Category *</label>
                <select id="category_id" name="category_id" required class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                    <option value="">Select a category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="mb-5">
                <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description *</label>
                <textarea id="description" name="description" rows="4" required
                          class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <label for="duration_minutes" class="block text-sm font-semibold text-slate-700 mb-2">Duration (minutes) *</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 60) }}" required min="1"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
                <div>
                    <label for="price_rwf" class="block text-sm font-semibold text-slate-700 mb-2">Your Price (RWF) *</label>
                    <input type="number" id="price_rwf" name="price_rwf" value="{{ old('price_rwf') }}" required min="0" step="0.01"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-6">
                <div>
                    <label for="icon" class="block text-sm font-semibold text-slate-700 mb-2">Icon</label>
                    <select id="icon" name="icon" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                        <option value="">Select icon</option>
                        @foreach(['scissors', 'sparkles', 'star', 'heart', 'eye', 'hand', 'pencil', 'leaf', 'plus', 'bolt'] as $iconOption)
                            <option value="{{ $iconOption }}" {{ old('icon') == $iconOption ? 'selected' : '' }}>{{ ucfirst($iconOption) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-700 mb-2">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm">
                </div>
            </div>

            <div class="mb-6">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded text-[#0f2557]">
                    <span class="text-sm font-medium text-slate-700">Active (visible to clients)</span>
                </label>
            </div>

            <button type="submit" class="px-6 py-3 bg-[#0f2557] text-white text-sm font-semibold rounded-xl border-none cursor-pointer">
                Create Service
            </button>
        </form>
    </div>
</div>
@endsection
