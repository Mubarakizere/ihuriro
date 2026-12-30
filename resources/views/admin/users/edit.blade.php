@extends('layouts.admin')

@section('title', 'Edit ' . $user->name)
@section('page-title', 'Edit User')

@section('content')
@php
    $currentRole = $user->isAdmin() ? 'admin' : ($user->role ?? 'customer');
    $hasAccess = $user->is_active ?? true;
@endphp

<!-- Header -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline mb-1.5">
            ← Back to Users
        </a>
        <div class="flex flex-wrap items-center gap-2.5">
            <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">{{ $user->name }}</h1>
            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-[11px] font-semibold rounded-md border {{ $hasAccess ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $hasAccess ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                {{ $hasAccess ? 'Access Active' : 'Access Revoked' }}
            </span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    <!-- Left Column: Account Details & Role -->
    <div class="lg:col-span-2 space-y-5">
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white border border-slate-200 rounded-xl p-5 space-y-4">
            @csrf
            @method('PUT')

            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 m-0">Account Information</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name *</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="role" class="block text-xs font-semibold text-slate-700 mb-1.5">Role & Permissions *</label>
                    <select id="role" name="role" required
                            class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        <option value="customer" {{ old('role', $currentRole) === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="provider" {{ old('role', $currentRole) === 'provider' ? 'selected' : '' }}>Service Provider</option>
                        <option value="admin" {{ old('role', $currentRole) === 'admin' ? 'selected' : '' }}>Super Admin</option>
                    </select>
                    @error('role') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Reset Password</label>
                    <input type="password" id="password" name="password" minlength="6" placeholder="Leave blank to keep current"
                           class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                    @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline">Cancel</a>
                <button type="submit"
                        class="px-4 py-2 text-xs font-semibold text-white bg-[#0f2557] border border-[#0f2557] rounded-lg hover:bg-[#1a3a7a] cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>

        @if($user->provider)
            <div class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 m-0">Linked Salon Profile</p>
                    <h3 class="text-sm font-bold text-slate-900 m-0 mt-0.5">{{ $user->provider->name }}</h3>
                    <p class="text-xs text-slate-500 m-0 mt-0.5">{{ $user->provider->address }}, {{ $user->provider->district ?? $user->provider->city }}</p>
                </div>
                <a href="{{ route('admin.providers.edit', $user->provider) }}"
                   class="px-3.5 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline self-start sm:self-auto">
                    Manage Salon →
                </a>
            </div>
        @endif
    </div>

    <!-- Right Column: Access Control -->
    <div class="space-y-5">
        <div class="bg-white border border-slate-200 rounded-xl p-5">
            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 m-0">Access Control</h2>

            <div class="mt-4 space-y-3">
                <div class="p-3 rounded-lg border {{ $hasAccess ? 'bg-emerald-50/50 border-emerald-200' : 'bg-red-50/50 border-red-200' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold {{ $hasAccess ? 'text-emerald-800' : 'text-red-800' }}">
                            {{ $hasAccess ? 'Account Access Granted' : 'Account Access Revoked' }}
                        </span>
                        <span class="w-2 h-2 rounded-full {{ $hasAccess ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                    </div>
                    <p class="text-[11px] {{ $hasAccess ? 'text-emerald-700/80' : 'text-red-700/80' }} mt-1 mb-0 leading-relaxed">
                        {{ $hasAccess
                            ? 'This user can sign in and access their assigned portal.'
                            : 'Sign-in is blocked and active sessions are terminated.' }}
                    </p>
                </div>

                @if(auth()->id() !== $user->id)
                    @if($hasAccess)
                        <button type="button" onclick="openAccessModal()"
                                class="w-full py-2.5 px-4 text-xs font-semibold text-red-600 bg-white border border-red-200 rounded-lg hover:bg-red-50 cursor-pointer transition-colors">
                            Revoke Access
                        </button>
                    @else
                        <form method="POST" action="{{ route('admin.users.toggle-access', $user) }}" class="m-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="w-full py-2.5 px-4 text-xs font-semibold text-white bg-emerald-600 border border-emerald-600 rounded-lg hover:bg-emerald-700 cursor-pointer transition-colors">
                                Grant Access
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-[11px] text-slate-400 m-0">You cannot revoke access on your own active Super Admin account.</p>
                @endif
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-5 text-xs space-y-2">
            <h2 class="text-sm font-bold text-slate-900 pb-2.5 border-b border-slate-100 m-0">Account Metadata</h2>
            <div class="flex justify-between pt-1">
                <span class="text-slate-500">User ID</span>
                <span class="font-mono text-slate-800">#{{ $user->id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Joined</span>
                <span class="text-slate-800">{{ $user->created_at?->format('M j, Y') ?? '—' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Last Updated</span>
                <span class="text-slate-800">{{ $user->updated_at?->diffForHumans() ?? '—' }}</span>
            </div>
        </div>
    </div>
</div>

<!-- Revoke Access Confirmation Modal -->
@if(auth()->id() !== $user->id && $hasAccess)
<div id="revoke-access-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4">
    <div onclick="closeAccessModal()" class="fixed inset-0 bg-slate-950/50 backdrop-blur-[1px]"></div>
    <div class="relative bg-white border border-slate-200 rounded-xl shadow-xl max-w-md w-full p-6 z-10">
        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-lg bg-red-50 border border-red-100 text-red-600 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
            <div class="flex-1">
                <h3 class="text-base font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Revoke User Access</h3>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Are you sure you want to revoke access for <strong class="text-slate-900">{{ $user->name }}</strong>?
                    They will be immediately blocked from signing in until you grant access again.
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.users.toggle-access', $user) }}" class="mt-6 flex items-center justify-end gap-2.5">
            @csrf
            @method('PATCH')
            <button type="button" onclick="closeAccessModal()"
                    class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 cursor-pointer">
                Cancel
            </button>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-red-600 border border-red-600 rounded-lg hover:bg-red-700 cursor-pointer">
                Revoke Access
            </button>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
function openAccessModal() {
    const m = document.getElementById('revoke-access-modal');
    if (m) { m.classList.remove('hidden'); m.classList.add('flex'); }
}
function closeAccessModal() {
    const m = document.getElementById('revoke-access-modal');
    if (m) { m.classList.add('hidden'); m.classList.remove('flex'); }
}
document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAccessModal(); });
</script>
@endpush
