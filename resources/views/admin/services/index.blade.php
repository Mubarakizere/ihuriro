@extends('layouts.admin')

@section('title', $mode === 'folder' ? $currentProvider->name . ' — Services' : 'Services Catalog')
@section('page-title', 'Services Catalog')

@section('content')
@if($mode === 'folders')
    <!-- LEVEL 1: PROVIDER FOLDERS VIEW -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-slate-900" style="font-family: 'Outfit', sans-serif;">Services by Provider</h1>
            <p class="text-xs text-slate-500 mt-0.5">Select a provider folder to view or manage their services ({{ $providerFolders->total() }} providers)</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.services.index', ['view' => 'all']) }}"
               class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 no-underline">
                Flat Table View
            </a>
            <a href="{{ route('admin.services.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] no-underline">
                + New Service
            </a>
        </div>
    </div>

    <!-- Folder Search & Global Service Search -->
    <div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <form method="GET" action="{{ route('admin.services.index') }}" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                    </svg>
                    <input type="text" name="folder_search" value="{{ request('folder_search') }}" placeholder="Filter provider folders by name or district..."
                           class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                </div>
                <select name="district" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700">
                    <option value="">All Districts</option>
                    @foreach($districts as $district)
                        <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-3.5 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">Go</button>
            </form>

            <form method="GET" action="{{ route('admin.services.index') }}" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" placeholder="Search a service across all providers..."
                           class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                </div>
                <button type="submit" class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg cursor-pointer hover:bg-slate-50">
                    Find Service
                </button>
            </form>
        </div>
    </div>

    <!-- Folders Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($providerFolders as $folder)
            @php $cats = $categoryBreakdown[$folder->id] ?? collect(); @endphp
            <a href="{{ route('admin.services.index', ['provider_id' => $folder->id]) }}"
               class="group bg-white border border-slate-200 rounded-xl p-4 hover:border-[#0f2557] hover:shadow-sm transition-all no-underline flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-9 h-9 rounded-lg bg-slate-100 border border-slate-200 text-slate-600 group-hover:bg-[#0f2557] group-hover:text-white group-hover:border-[#0f2557] flex items-center justify-center shrink-0 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-sm font-bold text-slate-900 truncate m-0">{{ $folder->name }}</h3>
                                <p class="text-[11px] text-slate-400 truncate m-0">{{ $folder->district ? $folder->district . ', ' : '' }}{{ $folder->city }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-0.5 text-[11px] font-semibold rounded bg-slate-100 text-slate-700 tabular-nums shrink-0">
                            {{ $folder->services_count }}
                        </span>
                    </div>

                    @if($cats->count() > 0)
                        <div class="flex flex-wrap gap-1.5 mb-3">
                            @foreach($cats->take(4) as $catItem)
                                <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-slate-50 border border-slate-200/70 text-slate-600">
                                    {{ $catItem->category_name }} ({{ $catItem->total }})
                                </span>
                            @endforeach
                            @if($cats->count() > 4)
                                <span class="px-2 py-0.5 text-[10px] font-medium text-slate-400">+{{ $cats->count() - 4 }} more</span>
                            @endif
                        </div>
                    @else
                        <p class="text-[11px] text-slate-400 mb-3">No services added yet</p>
                    @endif
                </div>

                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <span class="text-slate-500 tabular-nums">{{ $folder->active_services_count }} active</span>
                    <span class="font-semibold text-[#0f2557] group-hover:translate-x-0.5 transition-transform">Open folder →</span>
                </div>
            </a>
        @empty
            <div class="col-span-full bg-white border border-slate-200 rounded-xl py-12 text-center text-xs text-slate-400">
                No provider folders matched your filter.
            </div>
        @endforelse
    </div>

    @if($providerFolders->hasPages())
        <div class="mt-5">{{ $providerFolders->withQueryString()->links() }}</div>
    @endif

@else
    <!-- LEVEL 2 (INSIDE PROVIDER FOLDER) OR FLAT SEARCH VIEW -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
        <div>
            <div class="flex items-center gap-1.5 text-xs text-slate-500 mb-1">
                <a href="{{ route('admin.services.index') }}" class="hover:text-slate-900 no-underline text-slate-500">Provider Folders</a>
                <span>/</span>
                <span class="font-semibold text-slate-800">{{ $mode === 'folder' ? $currentProvider->name : 'All Services' }}</span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">
                {{ $mode === 'folder' ? $currentProvider->name . ' — Services' : 'All Services' }}
            </h1>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if($mode === 'folder')
                <button type="button" onclick="openCopyModal()"
                        class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 cursor-pointer">
                    Copy from Provider
                </button>
                <a href="{{ route('admin.services.create', ['provider_id' => $currentProvider->id]) }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] no-underline">
                    + Add Service
                </a>
            @else
                <a href="{{ route('admin.services.index') }}"
                   class="px-3.5 py-2 bg-white border border-slate-200 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-50 no-underline">
                    Folder View
                </a>
                <a href="{{ route('admin.services.create') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] no-underline">
                    + New Service
                </a>
            @endif
        </div>
    </div>

    @if($mode === 'folder')
        <!-- Category Sub-Folder Tabs -->
        <div class="flex flex-wrap items-center gap-1.5 mb-4">
            <a href="{{ route('admin.services.index', ['provider_id' => $currentProvider->id]) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
               {{ !request('category') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                All ({{ $categoryCounts->sum() }})
            </a>
            @foreach($categories as $cat)
                @php $cnt = $categoryCounts[$cat->id] ?? 0; @endphp
                @if($cnt > 0 || request('category') == $cat->id)
                    <a href="{{ route('admin.services.index', ['provider_id' => $currentProvider->id, 'category' => $cat->id]) }}"
                       class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
                       {{ request('category') == $cat->id ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                        {{ $cat->name }} ({{ $cnt }})
                    </a>
                @endif
            @endforeach
        </div>
    @endif

    <!-- Search Bar -->
    <div class="bg-white border border-slate-200 rounded-xl p-3 mb-4">
        <form method="GET" action="{{ route('admin.services.index') }}" class="flex flex-wrap items-center gap-2">
            @if($mode === 'folder')
                <input type="hidden" name="provider_id" value="{{ $currentProvider->id }}">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
            @else
                <input type="hidden" name="view" value="all">
            @endif

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search service name..."
                   class="flex-1 min-w-[200px] px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#0f2557]">

            @if($mode === 'flat')
                <select name="category" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            @endif

            <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">
                Filter
            </button>
            @if(request('search') || ($mode === 'flat' && request('category')))
                <a href="{{ route('admin.services.index', $mode === 'folder' ? ['provider_id' => $currentProvider->id] : ['view' => 'all']) }}"
                   class="px-3 py-2 text-xs text-slate-500 no-underline">Reset</a>
            @endif
        </form>
    </div>

    <!-- Compact Services Table -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200">
                        <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Service</th>
                        @if($mode === 'flat')
                            <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Provider</th>
                        @endif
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
                            <td class="py-2.5 px-4 text-xs font-semibold text-slate-900">{{ $service->name }}</td>
                            @if($mode === 'flat')
                                <td class="py-2.5 px-4 text-xs text-slate-700">{{ $service->provider->name ?? 'Unassigned' }}</td>
                            @endif
                            <td class="py-2.5 px-4">
                                <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded-md bg-slate-100 text-slate-700 border border-slate-200/60">
                                    {{ $service->category?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="py-2.5 px-4 text-xs text-slate-600 tabular-nums">{{ $service->formatted_duration }}</td>
                            <td class="py-2.5 px-4 text-xs font-semibold text-slate-900 text-right tabular-nums">{{ number_format($service->price_rwf) }} RWF</td>
                            <td class="py-2.5 px-4 text-center">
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
                            <td class="py-2.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('admin.services.edit', $service) }}"
                                       class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 no-underline">
                                        Edit
                                    </a>
                                    <button type="button"
                                            onclick="openServiceDeleteModal('{{ route('admin.services.destroy', $service) }}', '{{ addslashes($service->name) }}', '{{ addslashes($service->provider->name ?? 'Unassigned') }}')"
                                            class="px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 cursor-pointer">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $mode === 'flat' ? 7 : 6 }}" class="py-12 text-center text-xs text-slate-400">No services found in this folder.</td>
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
@endif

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

@if($mode === 'folder')
<!-- Copy Services Modal -->
<div id="copy-services-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeCopyModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Copy Services to {{ $currentProvider->name }}</h3>
        <p class="text-xs text-slate-500 mt-1 mb-4">Copy services from an existing provider (duplicates are skipped). You can edit prices afterward.</p>

        <form method="POST" action="{{ route('admin.services.copy') }}">
            @csrf
            <input type="hidden" name="target_provider_id" value="{{ $currentProvider->id }}">

            <label for="source_provider_id" class="block text-xs font-semibold text-slate-700 mb-1.5">Source Provider *</label>
            <select id="source_provider_id" name="source_provider_id" required
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 mb-5">
                <option value="">Select provider to copy from...</option>
                @foreach($providers as $p)
                    @if($p->id !== $currentProvider->id)
                        <option value="{{ $p->id }}">{{ $p->name }} ({{ $p->district ?? $p->city }})</option>
                    @endif
                @endforeach
            </select>

            <div class="flex items-center justify-end gap-2.5">
                <button type="button" onclick="closeCopyModal()"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                    Cancel
                </button>
                <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-[#0f2557] border border-[#0f2557] rounded-lg hover:bg-[#1a3a7a] cursor-pointer">
                    Copy Services
                </button>
            </div>
        </form>
    </div>
</div>
@endif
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

function openCopyModal() {
    const modal = document.getElementById('copy-services-modal');
    if (modal) { modal.classList.remove('hidden'); modal.classList.add('flex'); }
}

function closeCopyModal() {
    const modal = document.getElementById('copy-services-modal');
    if (modal) { modal.classList.add('hidden'); modal.classList.remove('flex'); }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') { closeServiceDeleteModal(); closeCopyModal(); }
});
</script>
@endpush
