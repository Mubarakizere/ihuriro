@extends('layouts.admin')

@section('title', 'New User')
@section('page-title', 'Create User')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-xs font-medium text-slate-500 hover:text-slate-900 no-underline mb-1.5">
        ← Back to Users
    </a>
    <h1 class="text-xl font-bold text-slate-900 m-0" style="font-family: 'Outfit', sans-serif;">Create User</h1>
</div>

<div class="max-w-xl bg-white border border-slate-200 rounded-xl p-5">
    <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
            @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address *</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
            @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="role" class="block text-xs font-semibold text-slate-700 mb-1.5">Role *</label>
            <select id="role" name="role" required
                    class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Super Admin</option>
            </select>
            <p class="text-[11px] text-slate-400 mt-1">To create a Service Provider with a salon profile, use <a href="{{ route('admin.providers.create') }}" class="text-[#0f2557] hover:underline">New Provider</a>.</p>
            @error('role') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password *</label>
            <input type="password" id="password" name="password" required minlength="6" placeholder="Minimum 6 characters"
                   class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
            @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-2">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-slate-200 rounded-lg hover:bg-slate-50 no-underline">Cancel</a>
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-[#0f2557] border border-[#0f2557] rounded-lg hover:bg-[#1a3a7a] cursor-pointer">
                Create User
            </button>
        </div>
    </form>
</div>
@endsection
