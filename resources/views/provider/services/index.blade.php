@extends('layouts.provider')

@section('title', 'My Services')
@section('page-title', 'My Services')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">My Services</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $services->total() }} {{ Str::plural('service', $services->total()) }} listed for {{ $provider->name }}</p>
    </div>
    <a href="{{ route('provider.services.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] no-underline self-start sm:self-auto">
        + New Service
    </a>
</div>

<!-- Category Sub-Folder Tabs -->
<div class="flex flex-wrap items-center gap-1.5 mb-4">
    <a href="{{ route('provider.services.index') }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
       {{ !request('category') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
        All ({{ $categoryCounts->sum() }})
    </a>
    @foreach($categories as $cat)
        @php $cnt = $categoryCounts[$cat->id] ?? 0; @endphp
        @if($cnt > 0 || request('category') == $cat->id)
            <a href="{{ route('provider.services.index', ['category' => $cat->id]) }}"
               class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
               {{ request('category') == $cat->id ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                {{ $cat->name }} ({{ $cnt }})
            </a>
        @endif
    @endforeach
</div>

<!-- Search -->
<div class="bg-white border border-slate-200 rounded-xl p-3 mb-4">
    <form method="GET" action="{{ route('provider.services.index') }}" class="flex flex-wrap items-center gap-2">
        @if(request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search your services..."
               class="flex-1 min-w-[200px] px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">Filter</button>
        @if(request('search'))
            <a href="{{ route('provider.services.index', request('category') ? ['category' => request('category')] : []) }}"
               class="px-3 py-2 text-xs text-slate-500 no-underline">Reset</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200">
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Service</th>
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
                        <td class="py-2.5 px-4">
                            <span class="inline-flex px-2 py-0.5 text-[11px] font-medium rounded-md bg-slate-100 text-slate-700 border border-slate-200/60">
                                {{ $service->category?->name ?? '—' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-4 text-xs text-slate-600 tabular-nums">{{ $service->formatted_duration }}</td>
                        <td class="py-2.5 px-4 text-xs font-semibold text-slate-900 text-right tabular-nums">{{ number_format($service->price_rwf) }} RWF</td>
                        <td class="py-2.5 px-4 text-center">
                            <form method="POST" action="{{ route('provider.services.toggle-active', $service) }}" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 text-[11px] font-semibold rounded-md border cursor-pointer transition-colors
                                        {{ $service->is_active ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $service->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    {{ $service->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="py-2.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('provider.services.edit', $service) }}"
                                   class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 no-underline">Edit</a>
                                <button type="button"
                                        onclick="openProviderDeleteModal('{{ route('provider.services.destroy', $service) }}', '{{ addslashes($service->name) }}')"
                                        class="px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 cursor-pointer">Delete</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-xs text-slate-400">You haven't added any services yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($services->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">{{ $services->withQueryString()->links() }}</div>
    @endif
</div>

<!-- Delete Modal -->
<div id="provider-delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeProviderDeleteModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Delete Service</h3>
        <p class="text-xs text-slate-600 mt-2">
            Are you sure you want to delete <strong id="provider-delete-name" class="text-slate-900"></strong>?
        </p>
        <form id="provider-delete-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeProviderDeleteModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg cursor-pointer">Cancel</button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg cursor-pointer">Delete</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openProviderDeleteModal(actionUrl, name) {
    document.getElementById('provider-delete-form').action = actionUrl;
    document.getElementById('provider-delete-name').textContent = name;
    const m = document.getElementById('provider-delete-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeProviderDeleteModal() {
    const m = document.getElementById('provider-delete-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeProviderDeleteModal(); });
</script>
@endpush
