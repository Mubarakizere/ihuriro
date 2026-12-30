@extends('layouts.admin')

@section('title', 'Service Providers')
@section('page-title', 'Service Providers')

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-900" style="font-family: 'Outfit', sans-serif;">Service Providers</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $providers->total() }} {{ Str::plural('salon', $providers->total()) }} registered on the platform</p>
    </div>
    <a href="{{ route('admin.providers.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors no-underline self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New Provider
    </a>
</div>

<!-- Filters -->
<div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
    <form method="GET" action="{{ route('admin.providers.index') }}" class="flex flex-wrap items-center gap-2.5">
        <div class="relative flex-1 min-w-[200px]">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search salon name, address, district..."
                   class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        </div>

        <select name="district" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">
            <option value="">All Districts</option>
            @foreach($districts as $district)
                <option value="{{ $district }}" {{ request('district') == $district ? 'selected' : '' }}>{{ $district }}</option>
            @endforeach
        </select>

        <select name="status" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-700 focus:outline-none focus:border-[#0f2557]">
            <option value="">All Statuses</option>
            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>

        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg hover:bg-slate-800 border-none cursor-pointer transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['search', 'district', 'status']))
            <a href="{{ route('admin.providers.index') }}" class="px-3 py-2 text-xs font-medium text-slate-500 hover:text-slate-800 no-underline">
                Reset
            </a>
        @endif
    </form>
</div>

<!-- Providers Table -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200">
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Salon / Provider</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Location</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Owner Account</th>
                    <th class="text-center py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Services</th>
                    <th class="text-center py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Bookings</th>
                    <th class="text-center py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($providers as $provider)
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr($provider->name, 0, 2)) }}
                                </div>
                                <div>
                                    <div class="text-xs font-semibold text-slate-900">{{ $provider->name }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $provider->phone ?: 'No phone' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs text-slate-700">{{ $provider->address }}</div>
                            <div class="text-[11px] text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <span>{{ $provider->district ? $provider->district . ', ' : '' }}{{ $provider->city }}</span>
                                @if($provider->latitude && $provider->longitude)
                                    <span class="px-1.5 py-0.2 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">GPS</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3.5 px-4">
                            <div class="text-xs font-medium text-slate-700">{{ $provider->user->name ?? '—' }}</div>
                            <div class="text-[11px] text-slate-400">{{ $provider->user->email ?? '—' }}</div>
                        </td>
                        <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-800 tabular-nums">{{ $provider->services_count }}</td>
                        <td class="py-3.5 px-4 text-center text-xs font-semibold text-slate-800 tabular-nums">{{ $provider->bookings_count }}</td>
                        <td class="py-3.5 px-4 text-center">
                            <form method="POST" action="{{ route('admin.providers.toggle-active', $provider) }}" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-md border cursor-pointer transition-colors
                                        {{ $provider->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $provider->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $provider->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.providers.edit', $provider) }}"
                                   class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 no-underline transition-colors">
                                    Edit
                                </a>
                                <button type="button"
                                        onclick="openDeleteModal('{{ route('admin.providers.destroy', $provider) }}', '{{ addslashes($provider->name) }}', {{ $provider->services_count }})"
                                        class="px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 cursor-pointer transition-colors">
                                    Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-xs text-slate-400">No service providers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($providers->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
            {{ $providers->withQueryString()->links() }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeDeleteModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Delete Provider</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Are you sure you want to delete <strong id="delete-provider-name" class="text-slate-900"></strong>?
                    This will permanently remove its <span id="delete-services-count"></span> service(s), bookings, and owner login account.
                </p>
            </div>
        </div>

        <form id="delete-provider-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                Delete Provider
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openDeleteModal(actionUrl, providerName, servicesCount) {
    document.getElementById('delete-provider-form').action = actionUrl;
    document.getElementById('delete-provider-name').textContent = providerName;
    document.getElementById('delete-services-count').textContent = servicesCount;

    const modal = document.getElementById('delete-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteModal() {
    const modal = document.getElementById('delete-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeDeleteModal();
});
</script>
@endpush
