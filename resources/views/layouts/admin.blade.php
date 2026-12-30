<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - IHURIRO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f8fafc;
        }
        .admin-sidebar {
            width: 248px;
            transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @media (max-width: 1023px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.open {
                transform: translateX(0);
            }
        }
        .content-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased text-slate-900">
    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" onclick="toggleSidebar()"
         class="fixed inset-0 bg-slate-950/40 backdrop-blur-[1px] z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
           class="admin-sidebar fixed top-0 left-0 h-screen bg-[#0a1628] border-r border-slate-800/80 z-50 flex flex-col select-none">

        <!-- Brand -->
        <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 no-underline">
                <div class="w-7 h-7 rounded-md bg-white text-[#0a1628] flex items-center justify-center font-bold text-xs tracking-tight" style="font-family: 'Outfit', sans-serif;">
                    IH
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-[15px] font-bold tracking-tight text-white" style="font-family: 'Outfit', sans-serif;">IHURIRO</span>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Admin</span>
                </div>
            </a>
            <button onclick="toggleSidebar()" class="lg:hidden p-1 text-slate-400 hover:text-white bg-transparent border-none cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Navigation -->
        @php
            $pendingBookingsCount = \App\Models\Booking::where('status', 'pending')->count();
        @endphp
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-6">
            <!-- Section: Overview -->
            <div>
                <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Overview</p>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors no-underline
                       {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800/90 text-white' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/40' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                </div>
            </div>

            <!-- Section: Marketplace -->
            <div>
                <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Marketplace</p>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.providers.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors no-underline
                       {{ request()->routeIs('admin.providers.*') ? 'bg-slate-800/90 text-white' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/40' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.providers.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span>Service Providers</span>
                    </a>

                    <a href="{{ route('admin.services.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors no-underline
                       {{ request()->routeIs('admin.services.*') ? 'bg-slate-800/90 text-white' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/40' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.services.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span>Services Catalog</span>
                    </a>
                </div>
            </div>

            <!-- Section: Operations -->
            <div>
                <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-500">Operations</p>
                <div class="space-y-0.5">
                    <a href="{{ route('admin.bookings.index') }}"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-[13px] font-medium transition-colors no-underline
                       {{ request()->routeIs('admin.bookings.*') ? 'bg-slate-800/90 text-white' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/40' }}">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.bookings.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>Bookings</span>
                        </span>
                        @if($pendingBookingsCount > 0)
                            <span class="px-1.5 py-0.5 text-[10px] font-semibold rounded bg-amber-500/20 text-amber-300 tabular-nums">
                                {{ $pendingBookingsCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] font-medium transition-colors no-underline
                       {{ request()->routeIs('admin.users.*') ? 'bg-slate-800/90 text-white' : 'text-slate-400 hover:text-slate-100 hover:bg-slate-800/40' }}">
                        <svg class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-500' }}" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>Users</span>
                    </a>
                </div>
            </div>

            <!-- Section: Portals -->
            <div>
                <p class="px-3 mb-2 text-[10px] font-semibold uppercase tracking-widest text-slate-500">External</p>
                <div class="space-y-0.5">
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-lg text-[13px] font-medium text-slate-400 hover:text-slate-100 hover:bg-slate-800/40 transition-colors no-underline">
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/>
                            </svg>
                            <span>Live Website</span>
                        </span>
                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </a>
                </div>
            </div>
        </nav>

        <!-- Account Footer -->
        <div class="p-3 border-t border-slate-800/80 shrink-0">
            <div class="flex items-center justify-between gap-2 px-2 py-1.5 rounded-lg bg-slate-900/60">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-md bg-slate-800 border border-slate-700 flex items-center justify-center text-xs font-semibold text-slate-200 shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold text-slate-100 truncate m-0">{{ Auth::user()->name }}</p>
                        <p class="text-[11px] text-slate-400 truncate m-0">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}" class="m-0 shrink-0">
                    @csrf
                    <button type="submit" title="Sign out"
                            class="p-1.5 rounded-md text-slate-400 hover:text-white hover:bg-slate-800 transition-colors bg-transparent border-none cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Wrapper -->
    <div class="lg:pl-[248px] min-h-screen flex flex-col">
        <!-- Top Bar -->
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4">
            <!-- Left: Mobile Menu + Breadcrumb -->
            <div class="flex items-center gap-3 min-w-0">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 bg-transparent border-none cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div class="hidden sm:flex items-center gap-1.5 text-xs text-slate-400 truncate">
                    <span>Admin</span>
                    <span>/</span>
                    <span class="font-semibold text-slate-800 truncate">@yield('page-title', 'Dashboard')</span>
                </div>
            </div>

            <!-- Center: Global Command Search (Ctrl+K) -->
            <div class="relative flex-1 max-w-md">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" id="global-admin-search" autocomplete="off"
                       placeholder="Search providers, services, bookings, users..."
                       class="w-full pl-9 pr-14 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs text-slate-800 placeholder-slate-400 focus:outline-none focus:bg-white focus:border-[#0f2557] transition-colors">
                <kbd class="hidden md:inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none">
                    Ctrl K
                </kbd>

                <!-- Search Results Dropdown -->
                <div id="global-search-results" class="hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg overflow-hidden z-50 max-h-80 overflow-y-auto"></div>
            </div>

            <!-- Right: Quick Actions, Pending Bell, Live Site, Account -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Quick + New Dropdown -->
                <div class="relative">
                    <button type="button" onclick="toggleDropdown('quick-create-menu')"
                            class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] border-none cursor-pointer transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="hidden sm:inline">New</span>
                    </button>
                    <div id="quick-create-menu" class="hidden absolute right-0 mt-1.5 w-44 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50">
                        <a href="{{ route('admin.providers.create') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">New Provider</a>
                        <a href="{{ route('admin.services.create') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">New Service</a>
                        <a href="{{ route('admin.users.create') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">New User</a>
                    </div>
                </div>

                <!-- Pending Bookings Notification -->
                <a href="{{ route('admin.bookings.index', ['status' => 'pending']) }}" title="Pending Bookings"
                   class="relative p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors no-underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    @if($pendingBookingsCount > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 rounded-full bg-amber-500"></span>
                    @endif
                </a>

                <!-- View Live Site -->
                <a href="{{ route('home') }}" target="_blank" title="View Live Website"
                   class="hidden sm:inline-flex p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition-colors no-underline">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>

                <!-- Profile Menu -->
                <div class="relative pl-1 border-l border-slate-200">
                    <button type="button" onclick="toggleDropdown('topbar-user-menu')"
                            class="flex items-center gap-2 p-1 rounded-lg hover:bg-slate-100 bg-transparent border-none cursor-pointer transition-colors">
                        <div class="w-7 h-7 rounded-md bg-[#0f2557] text-white flex items-center justify-center text-[11px] font-semibold">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <svg class="w-3.5 h-3.5 text-slate-400 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="topbar-user-menu" class="hidden absolute right-0 mt-1.5 w-52 bg-white border border-slate-200 rounded-xl shadow-lg py-1.5 z-50">
                        <div class="px-3.5 py-2 border-b border-slate-100">
                            <p class="text-xs font-semibold text-slate-900 truncate m-0">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-slate-400 truncate m-0">{{ Auth::user()->email }}</p>
                        </div>
                        <a href="{{ route('admin.users.edit', Auth::user()) }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">My Account</a>
                        <a href="{{ route('admin.users.index') }}" class="block px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50 no-underline">Manage Users</a>
                        <form method="POST" action="{{ route('admin.logout') }}" class="m-0 border-t border-slate-100 mt-1 pt-1">
                            @csrf
                            <button type="submit" class="w-full text-left px-3.5 py-2 text-xs font-medium text-red-600 hover:bg-red-50 bg-transparent border-none cursor-pointer">
                                Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6">
            @if(session('success'))
                <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center gap-2.5 text-emerald-800 text-xs font-medium">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-lg flex items-center gap-2.5 text-red-800 text-xs font-medium">
                    <svg class="w-4 h-4 text-red-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('sidebar-overlay').classList.toggle('hidden');
        }

        function toggleDropdown(id) {
            ['quick-create-menu', 'topbar-user-menu'].forEach(menuId => {
                const el = document.getElementById(menuId);
                if (!el) return;
                if (menuId === id) {
                    el.classList.toggle('hidden');
                } else {
                    el.classList.add('hidden');
                }
            });
        }

        document.addEventListener('click', (e) => {
            if (!e.target.closest('#quick-create-menu') && !e.target.closest('[onclick*="quick-create-menu"]')) {
                document.getElementById('quick-create-menu')?.classList.add('hidden');
            }
            if (!e.target.closest('#topbar-user-menu') && !e.target.closest('[onclick*="topbar-user-menu"]')) {
                document.getElementById('topbar-user-menu')?.classList.add('hidden');
            }
            if (!e.target.closest('#global-admin-search') && !e.target.closest('#global-search-results')) {
                document.getElementById('global-search-results')?.classList.add('hidden');
            }
        });

        // Ctrl+K / Cmd+K shortcut for global search
        const searchInput = document.getElementById('global-admin-search');
        const searchBox = document.getElementById('global-search-results');
        let searchTimer = null;

        document.addEventListener('keydown', (e) => {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                searchInput?.focus();
            } else if (e.key === 'Escape') {
                searchBox?.classList.add('hidden');
                document.getElementById('quick-create-menu')?.classList.add('hidden');
                document.getElementById('topbar-user-menu')?.classList.add('hidden');
            }
        });

        searchInput?.addEventListener('input', () => {
            clearTimeout(searchTimer);
            const q = searchInput.value.trim();
            if (q.length < 2) {
                searchBox.classList.add('hidden');
                return;
            }
            searchTimer = setTimeout(async () => {
                try {
                    const res = await fetch(`{{ route('admin.search') }}?q=${encodeURIComponent(q)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (!data.results || data.results.length === 0) {
                        searchBox.innerHTML = '<div class="px-4 py-3 text-xs text-slate-400">No matching results found.</div>';
                    } else {
                        searchBox.innerHTML = data.results.map(item => `
                            <a href="${item.url}" class="flex items-center justify-between px-3.5 py-2.5 hover:bg-slate-50 border-b border-slate-100 last:border-0 no-underline">
                                <div class="min-w-0 pr-3">
                                    <div class="text-xs font-semibold text-slate-900 truncate">${item.title}</div>
                                    <div class="text-[11px] text-slate-400 truncate">${item.subtitle}</div>
                                </div>
                                <span class="px-2 py-0.5 text-[10px] font-semibold rounded bg-slate-100 text-slate-600 shrink-0">${item.type}</span>
                            </a>
                        `).join('');
                    }
                    searchBox.classList.remove('hidden');
                } catch (err) {
                    searchBox.classList.add('hidden');
                }
            }, 220);
        });
    </script>

    @stack('scripts')
</body>
</html>
