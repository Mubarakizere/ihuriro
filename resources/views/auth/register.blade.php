@extends('layouts.app')

@section('title', 'Create Account - IHURIRO')

@section('content')
<section class="min-h-[80vh] bg-[#f8fafc] flex items-center justify-center py-16 px-4">
    <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl shadow-sm p-7 sm:p-8">
        <div class="mb-6">
            <h1 class="font-display text-2xl font-bold text-[#0f2557] mb-1">Create your account</h1>
            <p class="text-xs text-slate-500">Book nearby salons and track your appointments</p>
        </div>

        <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full Name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                       placeholder="e.g. Aline Uwimana"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       placeholder="you@example.com"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <input type="password" id="password" name="password" required minlength="6"
                       placeholder="Minimum 6 characters"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6"
                       placeholder="Re-enter password"
                       class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 bg-[#0f2557] text-white text-sm font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors border-none cursor-pointer">
                Create Account
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center text-xs text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-semibold text-[#0f2557] hover:underline">Sign in</a>
        </div>
    </div>
</section>
@endsection
