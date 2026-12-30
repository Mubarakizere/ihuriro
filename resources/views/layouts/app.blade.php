<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IHURIRO - Premium Beauty & Wellness Salon in Rwanda')</title>
    <meta name="description" content="@yield('description', 'IHURIRO offers premium beauty services including haircuts, hairstyling, lashes, makeup, nails, tattoo, and spa treatments in Rwanda. Book your appointment today!')">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/images/logo.png">
    <link rel="apple-touch-icon" href="/images/logo.png">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Heroicons -->
    <script src="https://unpkg.com/@heroicons/vue@2.0.13/dist/heroicons.min.js" defer></script>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="antialiased">
    <!-- Navigation -->
    @include('components.navbar')
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('components.footer')
    
    <!-- Mobile Menu Overlay -->
    <div id="mobile-menu" class="mobile-menu">
        <div class="p-6">
            <div class="flex justify-between items-center mb-8">
                <a href="{{ route('home') }}" class="font-display text-2xl font-bold text-[#0f2557]">IHURIRO</a>
                <button onclick="toggleMobileMenu()" class="p-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <nav class="flex flex-col gap-3">
                <a href="{{ route('home') }}" class="text-base font-medium py-2.5 border-b border-gray-100 {{ request()->routeIs('home') ? 'text-[#c59b49] font-semibold' : 'text-[#0f2557]' }}">Home</a>
                <a href="{{ route('providers.index') }}" class="text-base font-medium py-2.5 border-b border-gray-100 {{ request()->routeIs('providers.*') ? 'text-[#c59b49] font-semibold' : 'text-[#0f2557]' }}">Salons</a>
                <a href="{{ route('services.index') }}" class="text-base font-medium py-2.5 border-b border-gray-100 {{ request()->routeIs('services.*') ? 'text-[#c59b49] font-semibold' : 'text-[#0f2557]' }}">Services</a>
                <a href="{{ route('booking.my-bookings') }}" class="text-base font-medium py-2.5 border-b border-gray-100 {{ request()->routeIs('booking.my-bookings') ? 'text-[#c59b49] font-semibold' : 'text-[#0f2557]' }}">My Bookings</a>
                <a href="https://academy.divahousebeauty.com" target="_blank" class="text-base font-medium py-2.5 border-b border-gray-100 text-[#0f2557]">Beauty Academy</a>
                <a href="https://divahousebeauty.com" target="_blank" class="text-base font-medium py-2.5 border-b border-gray-100 text-[#0f2557]">Diva House Shop</a>
            </nav>
            <div class="mt-6 space-y-3">
                @guest
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="{{ route('login') }}" class="py-2.5 px-4 text-center text-sm font-semibold text-[#0f2557] border border-slate-200 rounded-lg">Log in</a>
                        <a href="{{ route('register') }}" class="py-2.5 px-4 text-center text-sm font-semibold text-[#0f2557] bg-slate-100 rounded-lg">Create account</a>
                    </div>
                @else
                    <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-between">
                        <span class="text-sm font-semibold text-slate-800 truncate">{{ Auth::user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-red-600 bg-transparent border-none cursor-pointer">Log out</button>
                        </form>
                    </div>
                @endguest
                <a href="{{ route('booking.create') }}" class="btn-primary block text-center">
                    Book Appointment
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Mobile menu toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('open');
            document.body.classList.toggle('overflow-hidden');
        }

        // Smart navbar: hide on scroll down, show on scroll up
        (function () {
            const navbar = document.getElementById('main-navbar');
            if (!navbar) return;
            let lastScrollY = window.scrollY;

            window.addEventListener('scroll', () => {
                const mobileOpen = document.getElementById('mobile-menu')?.classList.contains('open');
                if (mobileOpen) return;

                const currentScrollY = window.scrollY;
                if (currentScrollY > 80 && currentScrollY > lastScrollY) {
                    navbar.classList.add('-translate-y-full');
                } else {
                    navbar.classList.remove('-translate-y-full');
                }

                if (currentScrollY > 10) {
                    navbar.classList.add('shadow-sm');
                } else {
                    navbar.classList.remove('shadow-sm');
                }

                lastScrollY = currentScrollY <= 0 ? 0 : currentScrollY;
            }, { passive: true });
        })();

        // Close account dropdown when clicking outside
        document.addEventListener('click', (e) => {
            const menu = document.getElementById('nav-account-menu');
            if (menu && !e.target.closest('#nav-account-menu') && !e.target.closest('[onclick*="nav-account-menu"]')) {
                menu.classList.add('hidden');
            }
        });
        
        // Currency toggle
        let currentCurrency = localStorage.getItem('currency') || 'RWF';
        
        function updateCurrencyDisplay() {
            document.querySelectorAll('.price-display').forEach(el => {
                const rwf = el.dataset.rwf;
                const usd = el.dataset.usd;
                if (currentCurrency === 'USD') {
                    el.textContent = '$' + parseFloat(usd).toFixed(2);
                } else {
                    el.textContent = new Intl.NumberFormat().format(rwf) + ' RWF';
                }
            });
            
            document.querySelectorAll('.currency-btn').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.currency === currentCurrency);
            });
        }
        
        function setCurrency(currency) {
            currentCurrency = currency;
            localStorage.setItem('currency', currency);
            updateCurrencyDisplay();
        }
        
        document.addEventListener('DOMContentLoaded', updateCurrencyDisplay);
        
        // Scroll animations
        const animatedElements = document.querySelectorAll('[data-animate]');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated', entry.target.dataset.animate);
                }
            });
        }, { threshold: 0.1 });
        
        animatedElements.forEach(el => observer.observe(el));
    </script>
    
    @stack('scripts')
</body>
</html>
