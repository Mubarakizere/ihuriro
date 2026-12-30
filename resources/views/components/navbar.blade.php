<header id="main-navbar"
        class="fixed top-0 left-0 right-0 z-40 transition-transform duration-300 ease-in-out will-change-transform">
    <!-- Top Ecosystem Utility Bar -->
    <div class="bg-[#0a1220] text-slate-300 border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between text-[11px]">
            <div class="flex items-center gap-4 sm:gap-5 overflow-x-auto no-scrollbar">
                <a href="tel:+250780159059" class="inline-flex items-center gap-1.5 text-slate-300 hover:text-white no-underline whitespace-nowrap transition-colors">
                    <svg class="w-3 h-3 text-[#d8b467]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>+250 780 159 059</span>
                </a>
                <span class="text-slate-600">|</span>
                <a href="https://divahousebeauty.com" target="_blank" class="text-slate-300 hover:text-[#d8b467] no-underline whitespace-nowrap transition-colors">
                    Diva House Shop
                </a>
                <span class="text-slate-600">|</span>
                <a href="https://academy.divahousebeauty.com" target="_blank" class="inline-flex items-center gap-1 text-[#d8b467] hover:text-white font-medium no-underline whitespace-nowrap transition-colors">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                    </svg>
                    <span>Beauty Academy</span>
                </a>
            </div>

            <div class="hidden sm:flex items-center gap-4 shrink-0">
                <a href="{{ route('booking.my-bookings') }}" class="text-slate-300 hover:text-white no-underline transition-colors">Track Booking</a>
                @guest
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white no-underline transition-colors">Sign In</a>
                @endguest
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <div class="bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0 no-underline">
                    <img src="/images/logo.png" alt="IHURIRO" class="w-9 h-9 object-contain">
                    <span class="font-display text-xl font-bold text-[#0f2557] tracking-tight group-hover:opacity-80 transition-opacity">IHURIRO</span>
                </a>

                <!-- Desktop Navigation with Crisp Active Indicator -->
                <nav class="hidden lg:flex items-center gap-7 h-full">
                    <a href="{{ route('home') }}"
                       class="h-full inline-flex items-center text-sm transition-colors no-underline border-b-2
                       {{ request()->routeIs('home') ? 'font-semibold text-[#0f2557] border-[#c59b49]' : 'font-medium text-slate-600 border-transparent hover:text-[#0f2557]' }}">
                        Home
                    </a>
                    <a href="{{ route('providers.index') }}"
                       class="h-full inline-flex items-center text-sm transition-colors no-underline border-b-2
                       {{ request()->routeIs('providers.*') ? 'font-semibold text-[#0f2557] border-[#c59b49]' : 'font-medium text-slate-600 border-transparent hover:text-[#0f2557]' }}">
                        Salons
                    </a>
                    <a href="{{ route('services.index') }}"
                       class="h-full inline-flex items-center text-sm transition-colors no-underline border-b-2
                       {{ request()->routeIs('services.*') ? 'font-semibold text-[#0f2557] border-[#c59b49]' : 'font-medium text-slate-600 border-transparent hover:text-[#0f2557]' }}">
                        Services
                    </a>
                    <a href="{{ route('booking.my-bookings') }}"
                       class="h-full inline-flex items-center text-sm transition-colors no-underline border-b-2
                       {{ request()->routeIs('booking.my-bookings') ? 'font-semibold text-[#0f2557] border-[#c59b49]' : 'font-medium text-slate-600 border-transparent hover:text-[#0f2557]' }}">
                        My Bookings
                    </a>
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
    </div>
</header>

<!-- Spacer for fixed header (36px top bar + 64px navbar = 100px) -->
<div class="h-[100px]"></div>
