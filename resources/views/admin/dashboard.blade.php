@extends('layouts.admin')

@section('title', 'Overview')
@section('page-title', 'Platform Overview')

@section('content')
<!-- Top Header & Quick Actions -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-900" style="font-family: 'Outfit', sans-serif;">Executive Overview</h1>
        <p class="text-xs text-slate-500 mt-0.5">Live metrics across visitors, partner salons, services, and bookings</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <a href="{{ route('admin.providers.create') }}"
           class="px-3.5 py-2 bg-[#0f2557] text-white text-xs font-semibold rounded-lg hover:bg-[#1a3a7a] transition-colors no-underline">
            + New Provider
        </a>
        <a href="{{ route('admin.services.create') }}"
           class="px-3.5 py-2 bg-white text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg hover:bg-slate-50 transition-colors no-underline">
            + New Service
        </a>
        <a href="{{ route('admin.bookings.index') }}"
           class="px-3.5 py-2 bg-white text-slate-700 border border-slate-200 text-xs font-semibold rounded-lg hover:bg-slate-50 transition-colors no-underline">
            All Bookings
        </a>
    </div>
</div>

<!-- KPI Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <!-- Visitors -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-2">
            <span>UNIQUE VISITORS (30D)</span>
            <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">{{ number_format($stats['today_visitors']) }} today</span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tabular-nums" style="font-family: 'Outfit', sans-serif;">
            {{ number_format($stats['unique_visitors_30d']) }}
        </div>
        <div class="text-xs text-slate-400 mt-1.5 tabular-nums">
            {{ number_format($stats['page_views_30d']) }} total page views
        </div>
    </div>

    <!-- Revenue -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-2">
            <span>CONFIRMED REVENUE</span>
            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">RWF</span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tabular-nums" style="font-family: 'Outfit', sans-serif;">
            {{ number_format($stats['confirmed_revenue']) }} <span class="text-sm font-semibold text-slate-500">RWF</span>
        </div>
        <div class="text-xs text-slate-400 mt-1.5 tabular-nums">
            Avg. {{ number_format($stats['avg_booking_value']) }} RWF / booking
        </div>
    </div>

    <!-- Bookings -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-2">
            <span>TOTAL BOOKINGS</span>
            @if($stats['pending_bookings'] > 0)
                <span class="px-2 py-0.5 rounded bg-amber-50 text-amber-700 font-semibold">{{ $stats['pending_bookings'] }} pending</span>
            @else
                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-semibold">0 pending</span>
            @endif
        </div>
        <div class="text-2xl font-bold text-slate-900 tabular-nums" style="font-family: 'Outfit', sans-serif;">
            {{ number_format($stats['total_bookings']) }}
        </div>
        <div class="text-xs text-slate-400 mt-1.5">
            Across all partner salons
        </div>
    </div>

    <!-- Network Supply -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-center justify-between text-xs font-medium text-slate-500 mb-2">
            <span>SALONS & SERVICES</span>
            <span class="px-2 py-0.5 rounded bg-blue-50 text-[#0f2557] font-semibold">{{ $stats['active_providers'] }} active</span>
        </div>
        <div class="text-2xl font-bold text-slate-900 tabular-nums" style="font-family: 'Outfit', sans-serif;">
            {{ $stats['total_providers'] }} <span class="text-sm font-medium text-slate-400">salons</span>
        </div>
        <div class="text-xs text-slate-400 mt-1.5 tabular-nums">
            {{ $stats['active_services'] }} of {{ $stats['total_services'] }} services active
        </div>
    </div>
</div>

<!-- Primary Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
    <!-- 14-Day Traffic & Bookings -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl p-5">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Visitors & Bookings (Last 14 Days)</h2>
                <p class="text-xs text-slate-400">Daily unique visitors compared with new bookings</p>
            </div>
        </div>
        <div class="h-64">
            <canvas id="trendChart"></canvas>
        </div>
    </div>

    <!-- Bookings by Status Pie -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 flex flex-col">
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-900">Bookings by Status</h2>
            <p class="text-xs text-slate-400">Distribution across workflow states</p>
        </div>
        <div class="h-56 flex-1 flex items-center justify-center">
            <canvas id="statusPieChart"></canvas>
        </div>
    </div>
</div>

<!-- Secondary Charts Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
    <!-- Revenue by Provider -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-900">Revenue by Salon (RWF)</h2>
            <p class="text-xs text-slate-400">Confirmed & completed bookings</p>
        </div>
        <div class="h-56">
            <canvas id="providerBarChart"></canvas>
        </div>
    </div>

    <!-- Services by Category Pie -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-900">Services by Category</h2>
            <p class="text-xs text-slate-400">Active catalog breakdown</p>
        </div>
        <div class="h-56">
            <canvas id="categoryPieChart"></canvas>
        </div>
    </div>

    <!-- Devices Pie -->
    <div class="bg-white border border-slate-200 rounded-xl p-5">
        <div class="mb-4">
            <h2 class="text-sm font-bold text-slate-900">Visitor Devices (30d)</h2>
            <p class="text-xs text-slate-400">Client traffic by device type</p>
        </div>
        <div class="h-56">
            <canvas id="devicePieChart"></canvas>
        </div>
    </div>
</div>

<!-- Tables Row -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
    <!-- Recent Bookings -->
    <div class="lg:col-span-2 bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Recent Bookings</h2>
            <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-[#0f2557] hover:underline no-underline">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="text-left py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Client</th>
                        <th class="text-left py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Salon</th>
                        <th class="text-left py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Service</th>
                        <th class="text-left py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Date</th>
                        <th class="text-right py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Amount</th>
                        <th class="text-right py-2.5 px-4 text-[11px] font-semibold text-slate-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentBookings as $booking)
                        <tr class="border-b border-slate-50 hover:bg-slate-50/60">
                            <td class="py-3 px-4 text-xs font-semibold text-slate-800">{{ $booking->customer_name }}</td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $booking->provider->name ?? '—' }}</td>
                            <td class="py-3 px-4 text-xs text-slate-600">{{ $booking->service->name ?? '—' }}</td>
                            <td class="py-3 px-4 text-xs text-slate-500 tabular-nums">{{ $booking->booking_date->format('M j') }} • {{ $booking->formatted_time }}</td>
                            <td class="py-3 px-4 text-xs font-semibold text-slate-800 text-right tabular-nums">{{ number_format($booking->total_price_rwf) }} RWF</td>
                            <td class="py-3 px-4 text-right">
                                <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded {{ $booking->status_badge_class }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-xs text-slate-400">No bookings recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Top Salons & Top Pages -->
    <div class="space-y-4">
        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Top Salons</h2>
                <a href="{{ route('admin.providers.index') }}" class="text-xs font-semibold text-[#0f2557] hover:underline no-underline">Manage →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($topProviders as $provider)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-800 m-0">{{ $provider->name }}</p>
                            <p class="text-[11px] text-slate-400 m-0">{{ $provider->bookings_count }} bookings • {{ $provider->services_count }} services</p>
                        </div>
                        <span class="text-xs font-bold text-slate-900 tabular-nums">{{ number_format($provider->revenue_rwf ?? 0) }} RWF</span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-xs text-slate-400 text-center">No providers yet.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="text-sm font-bold text-slate-900">Top Visited Pages (30d)</h2>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($topPages as $page)
                    <div class="px-5 py-2.5 flex items-center justify-between">
                        <span class="text-xs font-mono text-slate-700 truncate pr-3">{{ $page->path }}</span>
                        <span class="text-xs font-semibold text-slate-900 tabular-nums shrink-0">{{ number_format($page->views) }} views</span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-xs text-slate-400 text-center">Visitor tracking starts after this deploy.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    Chart.defaults.font.family = "'Inter', sans-serif";
    Chart.defaults.font.size = 11;
    Chart.defaults.color = '#64748b';

    const palette = ['#0f2557', '#2563eb', '#0d9488', '#d97706', '#64748b', '#9333ea', '#e11d48'];

    // 1. 14-day Trend (Visitors + Bookings)
    new Chart(document.getElementById('trendChart'), {
        type: 'bar',
        data: {
            labels: @json($trendChart['labels']),
            datasets: [
                {
                    label: 'Unique Visitors',
                    data: @json($trendChart['visitors']),
                    backgroundColor: 'rgba(148, 163, 184, 0.35)',
                    borderRadius: 4,
                    order: 2
                },
                {
                    label: 'Bookings',
                    data: @json($trendChart['bookings']),
                    type: 'line',
                    borderColor: '#0f2557',
                    backgroundColor: '#0f2557',
                    borderWidth: 2,
                    pointRadius: 3,
                    tension: 0.3,
                    order: 1
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } }
            }
        }
    });

    // 2. Bookings by Status (Doughnut)
    new Chart(document.getElementById('statusPieChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusChart['labels']),
            datasets: [{
                data: @json($statusChart['data']),
                backgroundColor: ['#f59e0b', '#10b981', '#0f2557', '#ef4444'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } }
        }
    });

    // 3. Revenue by Provider (Horizontal Bar)
    new Chart(document.getElementById('providerBarChart'), {
        type: 'bar',
        data: {
            labels: @json($providerChart['labels']),
            datasets: [{
                label: 'Revenue (RWF)',
                data: @json($providerChart['revenue']),
                backgroundColor: '#0f2557',
                borderRadius: 4
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                y: { grid: { display: false } }
            }
        }
    });

    // 4. Services by Category (Pie)
    new Chart(document.getElementById('categoryPieChart'), {
        type: 'pie',
        data: {
            labels: @json($categoryChart['labels']),
            datasets: [{
                data: @json($categoryChart['data']),
                backgroundColor: palette,
                borderWidth: 1,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } }
        }
    });

    // 5. Visitor Devices (Doughnut)
    new Chart(document.getElementById('devicePieChart'), {
        type: 'doughnut',
        data: {
            labels: @json($deviceChart['labels']),
            datasets: [{
                data: @json($deviceChart['data']),
                backgroundColor: ['#0f2557', '#64748b', '#94a3b8'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '65%',
            plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true } } }
        }
    });
});
</script>
@endpush
