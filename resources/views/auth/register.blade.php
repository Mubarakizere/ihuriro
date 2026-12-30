<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Create Account - IHURIRO</title>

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
            <img src="/images/categories/hair.png" alt="IHURIRO Salon Experience"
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
                <p class="text-xs font-semibold uppercase tracking-widest text-blue-300 mb-3">Join IHURIRO</p>
                <h2 class="font-display text-4xl font-bold leading-tight mb-4">
                    Your beauty & wellness appointments, simplified.
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed mb-8">
                    Create a free account to discover nearby salons, compare services across Kigali, and keep track of all your bookings.
                </p>

                <ul class="space-y-2.5 text-xs text-slate-300 list-none p-0 m-0">
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        Find the closest salon or choose any partner location
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        Real-time time slot availability per salon
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                        Instant email confirmation & booking tracking
                    </li>
                </ul>
            </div>
        </div>

        <!-- Right Part: Clean Form Panel -->
        <div class="flex flex-col justify-between p-6 sm:p-10 lg:p-16 bg-white">
            <!-- Top Bar -->
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-[#0f2557] no-underline">
                    ← Back to Home
                </a>
                <a href="{{ route('login') }}" class="text-xs font-semibold text-[#0f2557] hover:underline no-underline">
                    Sign in
                </a>
            </div>

            <!-- Centered Form -->
            <div class="w-full max-w-sm mx-auto my-10">
                <div class="mb-7">
                    <div class="lg:hidden flex items-center gap-2 mb-5">
                        <span class="w-7 h-7 rounded-md bg-[#0f2557] text-white flex items-center justify-center font-display font-bold text-xs">IH</span>
                        <span class="font-display text-lg font-bold text-[#0f2557]">IHURIRO</span>
                    </div>
                    <h1 class="font-display text-2xl sm:text-3xl font-bold text-slate-900 mb-1.5">Create account</h1>
                    <p class="text-xs text-slate-500">Get started with your free client account</p>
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
                        <div class="relative">
                            <input type="password" id="password" name="password" required minlength="6" placeholder="Minimum 6 characters"
                                   class="w-full px-3.5 py-2.5 pr-10 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 focus:outline-none focus:bg-white focus:border-[#0f2557]">
                            <button type="button" onclick="togglePassword('password', this)"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 bg-transparent border-none cursor-pointer p-0 text-xs">
                                Show
                            </button>
                        </div>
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

                <p class="mt-6 text-center text-xs text-slate-500">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-[#0f2557] hover:underline">Sign in</a>
                </p>
            </div>

            <!-- Footer Note -->
            <div class="text-[11px] text-slate-400 text-center lg:text-left">
                © {{ date('Y') }} IHURIRO. All rights reserved.
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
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
