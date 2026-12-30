<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - IHURIRO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif-display { font-family: 'Playfair Display', Georgia, serif; }
    </style>
</head>
<body class="antialiased bg-white text-slate-900">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        <!-- Left Part: Dark Editorial Showcase -->
        <div class="relative hidden lg:flex flex-col justify-between p-12 xl:p-16 bg-[#0d1526] text-white overflow-hidden">
            <img src="/images/categories/hair.png" alt="IHURIRO"
                 class="absolute inset-0 w-full h-full object-cover opacity-15 mix-blend-luminosity">
            <div class="absolute inset-0" style="background: radial-gradient(circle at 25% 20%, rgba(197, 155, 73, 0.14), transparent 55%), linear-gradient(135deg, rgba(13, 21, 38, 0.96) 0%, rgba(15, 37, 87, 0.85) 100%);"></div>

            <!-- Brand -->
            <div class="relative z-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-white no-underline">
                    <span class="w-9 h-9 rounded-lg bg-[#c59b49] text-[#0d1526] flex items-center justify-center font-serif-display font-bold text-base">IH</span>
                    <span class="font-serif-display text-xl font-semibold tracking-wide">IHURIRO</span>
                </a>
            </div>

            <!-- Main Copy & Feature List -->
            <div class="relative z-10 max-w-md my-auto py-8">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#c59b49]/15 border border-[#c59b49]/30 text-[#d8b467] text-[10px] font-semibold tracking-widest uppercase mb-5">
                    Join IHURIRO
                </span>

                <h2 class="font-serif-display text-4xl xl:text-[42px] font-semibold leading-[1.15] text-white mb-4">
                    Your Beauty Appointments, Simplified
                </h2>

                <p class="text-sm text-slate-300 leading-relaxed mb-8">
                    Create your free account to explore top-rated salons near you, compare prices, and book your next treatment effortlessly.
                </p>

                <div class="space-y-5">
                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 text-[#d8b467] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-semibold text-white m-0">Location-Based Matching</h3>
                            <p class="text-xs text-slate-400 m-0 mt-0.5">See the closest salons first or pick any salon across Kigali.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 text-[#d8b467] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-semibold text-white m-0">Transparent Salon Pricing</h3>
                            <p class="text-xs text-slate-400 m-0 mt-0.5">Switch seamlessly between RWF and USD before you book.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-white/5 border border-white/10 text-[#d8b467] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xs font-semibold text-white m-0">Easy Booking Management</h3>
                            <p class="text-xs text-slate-400 m-0 mt-0.5">Track appointment status and receive instant email confirmations.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Left Footer -->
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-400 pt-6 border-t border-white/10">
                <span>© {{ date('Y') }} IHURIRO. All rights reserved.</span>
                <a href="{{ route('home') }}" class="text-slate-300 hover:text-white no-underline">← Back to Home</a>
            </div>
        </div>

        <!-- Right Part: Clean White Form Panel -->
        <div class="flex flex-col justify-between p-6 sm:p-10 lg:p-14 bg-white">
            <!-- Top Bar -->
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-[#0d1526] no-underline">
                    <span class="w-7 h-7 rounded-md bg-[#c59b49] text-[#0d1526] flex items-center justify-center font-serif-display font-bold text-xs">IH</span>
                    <span class="lg:hidden font-serif-display text-base font-semibold">IHURIRO</span>
                </a>
                <p class="text-xs text-slate-500 m-0">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-[#b88933] hover:underline no-underline ml-1">Sign In</a>
                </p>
            </div>

            <!-- Centered Form -->
            <div class="w-full max-w-md mx-auto my-8">
                <div class="mb-6">
                    <h1 class="font-serif-display text-3xl font-semibold text-slate-900 mb-1.5">Create Your Account</h1>
                    <p class="text-xs text-slate-500 m-0">Fill in your details to get started with IHURIRO.</p>
                </div>

                <!-- 2-Tab Switcher -->
                <div class="grid grid-cols-2 border-b border-slate-200 mb-6">
                    <a href="{{ route('login') }}"
                       class="flex items-center justify-center gap-2 py-2.5 text-xs font-medium text-slate-400 hover:text-slate-700 border-b-2 border-transparent no-underline">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Sign In
                    </a>
                    <a href="{{ route('register') }}"
                       class="flex items-center justify-center gap-2 py-2.5 text-xs font-semibold text-[#b88933] border-b-2 border-[#c59b49] no-underline">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                        Create Account
                    </a>
                </div>

                <form method="POST" action="{{ route('register.submit') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-[11px] font-semibold tracking-wider uppercase text-slate-700 mb-1.5">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                                   placeholder="Aline Uwimana"
                                   class="w-full pl-10 pr-4 py-3 bg-[#eef3fb] border border-slate-200/80 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#c59b49]">
                        </div>
                        @error('name') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-[11px] font-semibold tracking-wider uppercase text-slate-700 mb-1.5">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                                   placeholder="you@example.com"
                                   class="w-full pl-10 pr-4 py-3 bg-[#eef3fb] border border-slate-200/80 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#c59b49]">
                        </div>
                        @error('email') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-[11px] font-semibold tracking-wider uppercase text-slate-700 mb-1.5">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" id="password" name="password" required minlength="6" placeholder="Minimum 6 characters"
                                   class="w-full pl-10 pr-10 py-3 bg-[#eef3fb] border border-slate-200/80 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#c59b49]">
                            <button type="button" onclick="togglePassword('password')"
                                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer p-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-semibold tracking-wider uppercase text-slate-700 mb-1.5">
                            Confirm Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6" placeholder="Re-enter password"
                                   class="w-full pl-10 pr-4 py-3 bg-[#eef3fb] border border-slate-200/80 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#c59b49]">
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-4 bg-[#c59b49] hover:bg-[#b58b3a] text-white text-xs font-bold tracking-widest uppercase rounded-xl transition-colors border-none cursor-pointer shadow-sm">
                        Create Account →
                    </button>
                </form>

                <p class="mt-6 text-center text-[11px] text-slate-400">
                    By continuing, you agree to IHURIRO's <a href="{{ route('home') }}" class="underline text-slate-500">Terms of Service</a> &amp; <a href="{{ route('home') }}" class="underline text-slate-500">Privacy Policy</a>.
                </p>
            </div>

            <div class="lg:hidden text-center text-xs text-slate-400">
                <a href="{{ route('home') }}" class="text-slate-500 no-underline">← Back to Home</a>
            </div>
            <div class="hidden lg:block"></div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
