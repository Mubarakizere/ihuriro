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
        <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <button onclick="toggleSidebar()" class="lg:hidden p-2 -ml-2 rounded-lg text-slate-600 hover:bg-slate-100 bg-transparent border-none cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <span class="text-sm font-semibold text-slate-800">@yield('page-title', 'Dashboard')</span>
            </div>

            <div class="flex items-center gap-3 text-xs text-slate-500">
                <span class="hidden sm:inline">{{ now()->format('D, M j, Y') }}</span>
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
    </script>

    @stack('scripts')
</body>
</html>
