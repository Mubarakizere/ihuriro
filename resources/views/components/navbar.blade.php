<header id="main-navbar"
        class="fixed top-0 left-0 right-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 transition-transform duration-300 ease-in-out will-change-transform">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-[72px] gap-4">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0 no-underline">
                <span class="w-8 h-8 rounded-lg bg-[#0f2557] text-white flex items-center justify-center font-display font-bold text-xs tracking-tight">IH</span>
                <span class="font-display text-xl font-bold text-[#0f2557] tracking-tight group-hover:opacity-80 transition-opacity">IHURIRO</span>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-7">
                <a href="{{ route('home') }}" class="text-sm font-medium transition-colors no-underline {{ request()->routeIs('home') ? 'text-[#0f2557] font-semibold' : 'text-slate-600 hover:text-[#0f2557]' }}">Home</a>
                <a href="{{ route('providers.index') }}" class="text-sm font-medium transition-colors no-underline {{ request()->routeIs('providers.*') ? 'text-[#0f2557] font-semibold' : 'text-slate-600 hover:text-[#0f2557]' }}">Salons</a>
                <a href="{{ route('services.index') }}" class="text-sm font-medium transition-colors no-underline {{ request()->routeIs('services.*') ? 'text-[#0f2557] font-semibold' : 'text-slate-600 hover:text-[#0f2557]' }}">Services</a>
                <a href="{{ route('booking.my-bookings') }}" class="text-sm font-medium transition-colors no-underline {{ request()->routeIs('booking.my-bookings') ? 'text-[#0f2557] font-semibold' : 'text-slate-600 hover:text-[#0f2557]' }}">My Bookings</a>
                <a href="https://divahousebeauty.com" target="_blank" class="text-sm font-medium text-slate-600 hover:text-[#0f2557] transition-colors no-underline">Shopping</a>
            </nav>

            <!-- Right Side -->
            <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
                <!-- Currency Toggle -->
                <div class="hidden xl:flex currency-toggle">
                    <button class="currency-btn active" data-currency="RWF" onclick="setCurrency('RWF')">RWF</button>
                    <button class="currency-btn" data-currency="USD" onclick="setCurrency('USD')">USD</button>
                </div>

                @guest
                    <a href="{{ route('login') }}"
                       class="hidden md:inline-flex items-center px-3 py-2 text-xs font-semibold text-slate-700 hover:text-[#0f2557] transition-colors no-underline">
                        Log in
                    </a>
                    <a href="{{ route('register') }}"
                       class="hidden md:inline-flex items-center px-3.5 py-2 text-xs font-semibold text-[#0f2557] bg-slate-100 hover:bg-slate-200 rounded-lg transition-colors no-underline">
                        Create account
                    </a>
                @else
                    <div class="hidden md:block relative">
                        <button type="button" onclick="document.getElementById('nav-account-menu').classList.toggle('hidden')"
                                class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-800 border-none cursor-pointer transition-colors">
                            <span class="w-5 h-5 rounded bg-[#0f2557] text-white flex items-center justify-center text-[10px]">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </span>
                            <span class="max-w-[110px] truncate">{{ Auth::user()->name }}</span>
                        </button>
                        <div id="nav-account-menu" class="hidden absolute right-0 mt-2 w-48 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50">
                            @if(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">Admin Dashboard</a>
                            @elseif(Auth::user()->isProvider())
                                <a href="{{ route('provider.dashboard') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">Provider Portal</a>
                            @endif
                            <a href="{{ route('booking.my-bookings') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">My Bookings</a>
                            <form method="POST" action="{{ route('logout') }}" class="m-0 border-t border-slate-100 mt-1 pt-1">
                                @csrf
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-medium text-red-600 hover:bg-red-50 bg-transparent border-none cursor-pointer">
                                    Log out
                                </button>
                            </form>
                        </div>
                    </div>
                @endguest

                <!-- Primary CTA -->
                <a href="{{ route('booking.create') }}"
                   class="hidden sm:inline-flex items-center px-4 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors no-underline">
                    Book Now
                </a>

                <!-- Mobile Menu Button -->
                <button onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg text-slate-700 hover:bg-slate-100 bg-transparent border-none cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Spacer for fixed header -->
<div class="h-16 sm:h-[72px]"></div>
