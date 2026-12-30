@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
    <div>
        <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Users</h1>
        <p class="text-xs text-slate-500 mt-0.5">{{ $users->total() }} {{ Str::plural('user', $users->total()) }} registered on the platform</p>
    </div>
    <a href="{{ route('admin.users.create') }}"
       class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] no-underline self-start sm:self-auto">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        New User
    </a>
</div>

<!-- Role Tabs -->
<div class="flex flex-wrap items-center gap-1.5 mb-4">
    <a href="{{ route('admin.users.index', request()->except(['role', 'page'])) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-semibold no-underline border transition-colors
       {{ !request('role') ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
        All ({{ $roleCounts['all'] }})
    </a>
    @foreach(['admin' => 'Super Admins', 'provider' => 'Providers', 'customer' => 'Customers'] as $rKey => $rLabel)
        <a href="{{ route('admin.users.index', array_merge(request()->except('page'), ['role' => $rKey])) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline border transition-colors
           {{ request('role') === $rKey ? 'bg-[#0f2557] text-white border-[#0f2557]' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
            {{ $rLabel }} ({{ $roleCounts[$rKey] }})
        </a>
    @endforeach
</div>

<!-- Search -->
<div class="bg-white border border-slate-200 rounded-xl p-3.5 mb-5">
    <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap items-center gap-2.5">
        @if(request('role'))
            <input type="hidden" name="role" value="{{ request('role') }}">
        @endif
        <div class="relative flex-1 min-w-[200px]">
            <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name or email..."
                   class="w-full pl-9 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557]">
        </div>
        <button type="submit" class="px-4 py-2 bg-slate-900 text-white text-xs font-semibold rounded-lg border-none cursor-pointer">Filter</button>
        @if(request()->hasAny(['search', 'role']))
            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 text-xs text-slate-500 hover:text-slate-800 no-underline">Reset</a>
        @endif
    </form>
</div>

<!-- Table -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200">
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">User</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Role</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Access</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Linked Salon</th>
                    <th class="text-left py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Created</th>
                    <th class="text-right py-3 px-4 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($users as $user)
                    @php
                        $effectiveRole = $user->isAdmin() ? 'admin' : ($user->role ?? 'customer');
                        $roleBadge = match($effectiveRole) {
                            'admin' => 'bg-slate-900 text-white',
                            'provider' => 'bg-blue-50 text-[#0f2557] border border-blue-200',
                            default => 'bg-slate-100 text-slate-700 border border-slate-200/70',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/60 transition-colors">
                        <td class="py-2.5 px-4">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-md bg-slate-100 border border-slate-200 text-slate-700 flex items-center justify-center text-[11px] font-bold shrink-0">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                                <span class="text-xs font-semibold text-slate-900">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="ml-1 text-[10px] font-medium text-slate-400">(You)</span>
                                    @endif
                                </span>
                            </div>
                        </td>
                        <td class="py-2.5 px-4 text-xs text-slate-600">{{ $user->email }}</td>
                        <td class="py-2.5 px-4">
                            <span class="inline-flex px-2 py-0.5 text-[11px] font-semibold rounded-md {{ $roleBadge }}">
                                {{ $effectiveRole === 'admin' ? 'Super Admin' : ucfirst($effectiveRole) }}
                            </span>
                        </td>
                        <td class="py-2.5 px-4">
                            @php $userActive = $user->is_active ?? true; @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-semibold rounded-md border {{ $userActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $userActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                {{ $userActive ? 'Granted' : 'Revoked' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-4 text-xs text-slate-600">
                            @if($user->provider)
                                <a href="{{ route('admin.providers.edit', $user->provider) }}" class="text-[#0f2557] font-medium hover:underline no-underline">
                                    {{ $user->provider->name }}
                                </a>
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-2.5 px-4 text-xs text-slate-500 tabular-nums">{{ $user->created_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="py-2.5 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="px-2.5 py-1.5 text-xs font-medium text-slate-700 bg-white border border-slate-200 rounded-md hover:bg-slate-50 no-underline">
                                    Edit
                                </a>
                                @if(auth()->id() !== $user->id)
                                    <button type="button"
                                            onclick="openUserDeleteModal('{{ route('admin.users.destroy', $user) }}', '{{ addslashes($user->name) }}', '{{ addslashes($user->provider->name ?? '') }}')"
                                            class="px-2.5 py-1.5 text-xs font-medium text-red-600 bg-white border border-red-200 rounded-md hover:bg-red-50 cursor-pointer">
                                        Delete
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-12 text-center text-xs text-slate-400">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="user-delete-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeUserDeleteModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Delete User</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Are you sure you want to delete <strong id="du-name" class="text-slate-900"></strong>?
                    <span id="du-provider-warn" class="hidden text-red-600 font-medium"> This will also delete their linked salon (<span id="du-provider-name"></span>) and its services.</span>
                </p>
            </div>
        </div>

        <form id="user-delete-form" method="POST" action="" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeUserDeleteModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                Delete User
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openUserDeleteModal(actionUrl, userName, providerName) {
    document.getElementById('user-delete-form').action = actionUrl;
    document.getElementById('du-name').textContent = userName;
    const warn = document.getElementById('du-provider-warn');
    if (providerName) {
        document.getElementById('du-provider-name').textContent = providerName;
        warn.classList.remove('hidden');
    } else {
        warn.classList.add('hidden');
    }
    const m = document.getElementById('user-delete-modal');
    m.classList.remove('hidden'); m.classList.add('flex');
}
function closeUserDeleteModal() {
    const m = document.getElementById('user-delete-modal');
    m.classList.add('hidden'); m.classList.remove('flex');
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeUserDeleteModal(); });
</script>
@endpush
