<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign In - IHURIRO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-display { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body class="antialiased bg-white text-slate-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Part: Full-Height Editorial Visual -->
        <div class="relative hidden lg:flex flex-col justify-between p-12 bg-[#0a1628] text-white overflow-hidden">
            <img src="/images/categories/makeup.png" alt="IHURIRO Beauty & Wellness"
                 class="absolute inset-0 w-full h-full object-cover opacity-40">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0a1628] via-[#0a1628]/60 to-[#0a1628]/40"></div>

            <!-- Brand -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white no-underline">
                    <span class="w-8 h-8 rounded-lg bg-white text-[#0a1628] flex items-center justify-center font-display font-bold text-xs">IH</span>
                    <span class="font-display text-xl font-bold tracking-tight">IHURIRO</span>
                </a>
            </div>

            <!-- Editorial Copy -->
            <div class="relative z-10 max-w-md">
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 mb-3">Beauty & Wellness Marketplace</p>
                <h2 class="font-display text-4xl font-bold leading-tight mb-4">
                    Book trusted salons near you in seconds.
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed mb-8">
                    Compare transparent RWF & USD pricing, find salons closest to your location, and manage every appointment in one place.
                </p>

                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/15 text-xs">
                    <div>
                        <div class="font-display text-lg font-bold text-white">GPS</div>
                        <div class="text-slate-400">Nearby salons</div>
                    </div>
                    <div>
                        <div class="font-display text-lg font-bold text-white">RWF / USD</div>
                        <div class="text-slate-400">Clear pricing</div>
                    </div>
                    <div>
                        <div class="font-display text-lg font-bold text-white">Instant</div>
                        <div class="text-slate-400">Slot booking</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Part: Clean Form Panel -->
        <div class="flex flex-col justify-between p-6 sm:p-10 lg:p-16 bg-white">
            <!-- Top Bar -->
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#0f2557] no-underline">
                    ← Back to Home
                </a>
                <a href="{{ route('register') }}" class="text-xs font-semibold text-[#0f2557] hover:underline no-underline">
                    Create account
                </a>
            </div>

            <!-- Centered Form -->
            <div class="w-full max-w-sm mx-auto my-12">
                <div class="mb-7">
                    <div class="lg:hidden flex items-center gap-2 mb-5">
                        <span class="w-7 h-7 rounded-md bg-[#0f2557] text-white flex items-center justify-center font-display font-bold text-xs">IH</span>
                        <span class="font-display text-lg font-bold text-[#0f2557]">IHURIRO</span>
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mb-1.5">Sign in</h1>
                    <p class="text-xs text-slate-500">Enter your credentials to access your account</p>
                </div>

                @if(session('error'))
                    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-xs font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="you@example.com"
                               class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                        @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required placeholder="••••••••"
                                   class="w-full px-3.5 py-2.5 pr-10 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            <button type="button" onclick="togglePassword('password')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer p-0 text-xs">
                                Show
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#0f2557]">
                            Keep me signed in
                        </label>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-[#0f2557] text-white text-sm font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors border-none cursor-pointer">
                        Sign In
                    </button>
                </form>

                <p class="mt-6 text-center text-xs text-slate-500">
                    New to IHURIRO?
                    <a href="{{ route('register') }}" class="font-semibold text-[#0f2557] hover:underline">Create an account</a>
                </p>
            </div>

            <!-- Footer Note -->
            <div class="text-[11px] text-slate-400 text-center lg:text-left">
                © {{ date('Y') }} IHURIRO. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const btn = event.currentTarget;
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        }
    </script>
</body>
</html>
