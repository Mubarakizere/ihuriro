@extends('layouts.admin')

@section('title', 'Services Catalog')
@section('page-title', 'Services Catalog')

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-900" style="font-family: 'Outfit', sans-serif;">Services Catalog</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $services->total() }} {{ Str::plural('service', $services->total()) }} across all providers</p>
    </div>
    <a href="{{ route('admin.services.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors no-underline self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Service
    </a>
</div>

<!-- Filters -->
<div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
    <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-wrap items-center gap-2.5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search service name..."
                   class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        </div>

        <select name="provider_id" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">
            <option value="">All Providers</option>
            @foreach($providers as $provider)
                <option value="{{ $provider->id }}" {{ request('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
            @endforeach
        </select>

        <select name="category" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800 border-none cursor-pointer transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['search', 'category', 'provider_id']))
            <a href="{{ route('admin.services.index') }}" class="px-3 py-2 text-xs font-medium text-slate-500 hover:text-slate-800 no-underline">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Services Table -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200">
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Service</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Category</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Duration</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Price</th>
                    <th class="text-center py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($services as $service)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center shrink-0">
                                    @include('components.service-icon', ['icon' => $service->icon])
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-slate-900 truncate">{{ $service->name }}</div>
                                    <div class="text-[11px] text-slate-400 truncate max-w-[240px]">{{ $service->description }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-700">
                            {{ $service->provider->name ?? 'Unassigned' }}
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded-md bg-slate-100 text-slate-700 border border-slate-200/60">
                                {{ $service->category?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="py-3.5 px-4 text-xs text-slate-600 tabular-nums">{{ $service->formatted_duration }}</td>
                        <td class="py-3.5 px-4 text-xs font-semibold text-slate-900 text-right tabular-nums">
                            {{ number_format($service->price_rwf) }} RWF
                        </td>
                        <td class="py-3.5 px-4 text-center">
                            <form method="POST" action="{{ route('admin.services.toggle-active', $service) }}" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-md border cursor-pointer transition-colors
                                        {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.services.edit', $service) }}"
                                   class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 no-underline transition-colors">
                                    Edit
                                </a>
                                <button type="button"
                                        onclick="openServiceDeleteModal('{{ route('admin.services.destroy', $service) }}', '{{ addslashes($service->name) }}', '{{ addslashes($service->provider->name ?? 'Unassigned') }}')"
                                        class="px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 cursor-pointer transition-colors">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-xs text-slate-400">No services found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
            {{ $services->withQueryString()->links() }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="service-delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeServiceDeleteModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Delete Service</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Are you sure you want to delete <strong id="delete-service-name" class="text-slate-900"></strong>
                    from <span id="delete-service-provider" class="font-medium text-slate-800"></span>? This action cannot be undone.
                </p>
            </div>
        </div>

        <form id="delete-service-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeServiceDeleteModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                Delete Service
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openServiceDeleteModal(actionUrl, serviceName, providerName) {
    document.getElementById('delete-service-form').action = actionUrl;
    document.getElementById('delete-service-name').textContent = serviceName;
    document.getElementById('delete-service-provider').textContent = providerName;

    const modal = document.getElementById('service-delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeServiceDeleteModal() {
    const modal = document.getElementById('service-delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeServiceDeleteModal();
});
</script>
@endpush
