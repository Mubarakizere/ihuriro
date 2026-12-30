@extends('layouts.admin')

@section('title', 'Service Providers')
@section('page-title', 'Service Providers')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-[#0f2557]" style="font-family: 'Outfit', sans-serif;">Manage Providers</h1>
        <p class="text-sm text-slate-500 mt-1">{{ $providers->total() }} providers registered</p>
    </div>
    <a href="{{ route('admin.providers.create') }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0f2557] text-white text-sm font-semibold rounded-xl hover:bg-[#1a3a7a] transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add Provider
    </a>
</div>

<div class="content-card p-4 mb-6">
    <form method="GET" action="{{ route('admin.providers.index') }}" class="flex flex-wrap gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, address, district..."
               class="flex-1 min-w-[200px] px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-[#0f2557]">
        <select name="district" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none">
            <option value="">All Districts</option>
            @foreach($districts as $district)
                <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
            @endforeach
        </select>
        <select name="status" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none">
            <option value="">All Statuses</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        <button type="submit" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl border border-slate-200 hover:bg-slate-200 cursor-pointer">
            Filter
        </button>
        @if(request()->hasAny(['search', 'district', 'status']))
            <a href="{{ route('admin.providers.index') }}" class="px-4 py-2.5 text-slate-500 text-sm font-medium">Clear</a>
        @endif
    </form>
</div>

<div class="content-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200">
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Location</th>
                    <th class="text-left py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Owner Account</th>
                    <th class="text-center py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Services</th>
                    <th class="text-center py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Bookings</th>
                    <th class="text-center py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right py-3.5 px-5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($providers as $provider)
                    <tr class="border-b border-slate-100 hover:bg-slate-50/50">
                        <td class="py-4 px-5">
                            <div class="font-semibold text-slate-800 text-sm">{{ $provider->name }}</div>
                            <div class="text-xs text-slate-500">{{ $provider->phone ?? 'No phone' }}</div>
                        </td>
                        <td class="py-4 px-5 text-sm text-slate-600">
                            <div>{{ $provider->address }}</div>
                            <div class="text-xs text-slate-400">
                                {{ $provider->district ? $provider->district . ', ' : '' }}{{ $provider->city }}
                                @if($provider->latitude && $provider->longitude)
                                    • GPS Ready
                                @endif
                            </div>
                        </td>
                        <td class="py-4 px-5 text-sm text-slate-600">
                            <div>{{ $provider->user->name ?? '—' }}</div>
                            <div class="text-xs text-slate-400">{{ $provider->user->email ?? '—' }}</div>
                        </td>
                        <td class="py-4 px-5 text-center text-sm font-semibold text-[#0f2557]">{{ $provider->services_count }}</td>
                        <td class="py-4 px-5 text-center text-sm font-semibold text-purple-600">{{ $provider->bookings_count }}</td>
                        <td class="py-4 px-5 text-center">
                            <form method="POST" action="{{ route('admin.providers.toggle-active', $provider) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="px-3 py-1 text-xs font-semibold rounded-full border-none cursor-pointer {{ $provider->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                    {{ $provider->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-4 px-5 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.providers.edit', $provider) }}"
                                   class="px-3 py-1.5 text-xs font-medium text-[#0f2557] bg-blue-50 rounded-lg hover:bg-blue-100">Edit</a>
                                <form method="POST" action="{{ route('admin.providers.destroy', $provider) }}"
                                      onsubmit="return confirm('Delete this provider and all its services?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 border-none cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-slate-500 text-sm">No service providers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($providers->hasPages())
        <div class="p-4 border-t border-slate-100">
            {{ $providers->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
