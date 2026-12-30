@extends('layouts.admin')

@section('title', 'Edit ' . $user->name)
@section('page-title', 'Edit User')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline mb-1.5">
        ← Back to Users
    </a>
    <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">{{ $user->name }}</h1>
</div>

<div class="max-w-xl bg-white border border-slate-200 rounded-xl p-5">
    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
        @csrf
        @method('PUT')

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

        @php $currentRole = $user->isAdmin() ? 'admin' : ($user->role ?? 'customer'); @endphp
        <div>
            <label for="role" class="block text-xs font-semibold text-slate-700 mb-1.5">Role *</label>
            <select id="role" name="role" required
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                <option value="customer" {{ old('role', $currentRole) === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="provider" {{ old('role', $currentRole) === 'provider' ? 'selected' : '' }}>Provider</option>
                <option value="admin" {{ old('role', $currentRole) === 'admin' ? 'selected' : '' }}>Super Admin</option>
            </select>
            @error('role') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Reset Password</label>
            <input type="password" id="password" name="password" minlength="6" placeholder="Leave blank to keep current password"
                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
            @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        @if($user->provider)
            <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 text-xs text-slate-600 flex items-center justify-between">
                <span>Linked Salon: <strong class="text-slate-900">{{ $user->provider->name }}</strong></span>
                <a href="{{ route('admin.providers.edit', $user->provider) }}" class="text-[#0f2557] font-semibold hover:underline no-underline">Edit Salon →</a>
            </div>
        @endif

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline">Cancel</a>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#0f2557] border border-[#0f2557] rounded-lg hover:bg-[#1a3a7a] cursor-pointer">
                Save Changes
            </button>
        </div>
    </form>
</div>
@endsection
