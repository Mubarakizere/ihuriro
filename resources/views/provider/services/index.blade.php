@extends('layouts.provider')

@section('title', 'My Services')
@section('page-title', 'My Services')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0f2557]" style="font-family: 'Outfit', sans-serif;">My Services</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $services->total() }} services listed for {{ $provider->name }}</p>
    </div>
    <a href="{{ route('provider.services.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0f2557] text-white text-sm font-semibold rounded-xl">
        + Add New Service
    </a>
</div>

<div class="content-card p-4 mb-6">
    <form method="GET" action="{{ route('provider.services.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search your services..."
               class="flex-1 min-w-[200px] px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
        <select name="category" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl border border-slate-200 cursor-pointer">
            Filter
        </button>
    </form>
</div>

<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Service</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Category</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Duration</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Price (RWF)</th>
                    <th class="text-center py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                    <th class="text-right py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr class="border-b border-slate-100">
                        <td class="py-4 px-5 font-semibold text-slate-800 text-sm">{{ $service->name }}</td>
                        <td class="py-4 px-5 text-sm text-slate-600">{{ $service->category?->name ?? '—' }}</td>
                        <td class="py-4 px-5 text-sm text-slate-600">{{ $service->formatted_duration }}</td>
                        <td class="py-4 px-5 text-sm font-semibold text-[#0f2557]">{{ number_format($service->price_rwf) }} RWF</td>
                        <td class="py-4 px-5 text-center">
                            <form method="POST" action="{{ route('provider.services.toggle-active', $service) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-1 text-xs font-semibold rounded-full border-none cursor-pointer {{ $service->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('provider.services.edit', $service) }}" class="px-3 py-1.5 text-xs font-medium text-[#0f2557] bg-blue-50 rounded-lg">Edit</a>
                                <form method="POST" action="{{ route('provider.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg border-none cursor-pointer">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-500 text-sm">You haven't added any services yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
        <div class="p-4 border-t border-slate-100">{{ $services->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
