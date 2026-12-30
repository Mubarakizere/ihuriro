<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Provider;
use App\Models\Service;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $confirmedRevenue = (float) Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price_rwf');
        $totalBookings = Booking::count();
        $completedOrConfirmedCount = Booking::whereIn('status', ['confirmed', 'completed'])->count();

        $hasVisits = Schema::hasTable('visits');
        $uniqueVisitors30d = $hasVisits
            ? Visit::where('visited_date', '>=', now()->subDays(29)->toDateString())->distinct('ip_hash')->count('ip_hash')
            : 0;
        $totalPageViews30d = $hasVisits
            ? Visit::where('visited_date', '>=', now()->subDays(29)->toDateString())->count()
            : 0;
        $todayVisitors = $hasVisits
            ? Visit::where('visited_date', now()->toDateString())->distinct('ip_hash')->count('ip_hash')
            : 0;

        $stats = [
            'unique_visitors_30d' => $uniqueVisitors30d,
            'page_views_30d' => $totalPageViews30d,
            'today_visitors' => $todayVisitors,
            'total_providers' => Provider::count(),
            'active_providers' => Provider::where('is_active', true)->count(),
            'total_services' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'total_bookings' => $totalBookings,
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_revenue' => $confirmedRevenue,
            'avg_booking_value' => $completedOrConfirmedCount > 0 ? round($confirmedRevenue / $completedOrConfirmedCount) : 0,
        ];

        // 14-day trend: Visitors vs Bookings
        $days = collect(range(13, 0))->map(fn ($i) => now()->subDays($i)->toDateString());
        $bookingsByDay = Booking::select(DB::raw('DATE(created_at) as day'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('day')
            ->pluck('total', 'day');

        $visitorsByDay = $hasVisits
            ? Visit::select('visited_date', DB::raw('COUNT(DISTINCT ip_hash) as total'))
                ->where('visited_date', '>=', now()->subDays(13)->toDateString())
                ->groupBy('visited_date')
                ->pluck('total', 'visited_date')
            : collect();

        $trendChart = [
            'labels' => $days->map(fn ($d) => Carbon::parse($d)->format('M j'))->values(),
            'bookings' => $days->map(fn ($d) => (int) ($bookingsByDay[$d] ?? 0))->values(),
            'visitors' => $days->map(fn ($d) => (int) ($visitorsByDay[$d] ?? 0))->values(),
        ];

        // Bookings by Status (Pie)
        $statusCounts = Booking::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = [
            'labels' => ['Pending', 'Confirmed', 'Completed', 'Cancelled'],
            'data' => [
                (int) ($statusCounts['pending'] ?? 0),
                (int) ($statusCounts['confirmed'] ?? 0),
                (int) ($statusCounts['completed'] ?? 0),
                (int) ($statusCounts['cancelled'] ?? 0),
            ],
        ];

        // Services by Category (Pie)
        $categories = Category::withCount(['services' => fn ($q) => $q->where('is_active', true)])
            ->orderByDesc('services_count')
            ->get()
            ->filter(fn ($c) => $c->services_count > 0);

        $categoryChart = [
            'labels' => $categories->pluck('name')->values(),
            'data' => $categories->pluck('services_count')->values(),
        ];

        // Visitor Devices (Pie)
        $deviceCounts = $hasVisits
            ? Visit::where('visited_date', '>=', now()->subDays(29)->toDateString())
                ->select('device_type', DB::raw('COUNT(*) as total'))
                ->groupBy('device_type')
                ->pluck('total', 'device_type')
            : collect();

        $deviceChart = [
            'labels' => ['Mobile', 'Desktop', 'Tablet'],
            'data' => [
                (int) ($deviceCounts['mobile'] ?? 0),
                (int) ($deviceCounts['desktop'] ?? 0),
                (int) ($deviceCounts['tablet'] ?? 0),
            ],
        ];

        // Top Providers by Revenue & Bookings (Bar + Table)
        $topProviders = Provider::withCount(['services', 'bookings'])
            ->withSum(['bookings as revenue_rwf' => fn ($q) => $q->whereIn('status', ['confirmed', 'completed'])], 'total_price_rwf')
            ->orderByDesc('revenue_rwf')
            ->orderByDesc('bookings_count')
            ->take(6)
            ->get();

        $providerChart = [
            'labels' => $topProviders->pluck('name')->values(),
            'revenue' => $topProviders->map(fn ($p) => (float) ($p->revenue_rwf ?? 0))->values(),
            'bookings' => $topProviders->pluck('bookings_count')->values(),
        ];

        // Top Visited Pages
        $topPages = $hasVisits
            ? Visit::where('visited_date', '>=', now()->subDays(29)->toDateString())
                ->select('path', DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT ip_hash) as unique_views'))
                ->groupBy('path')
                ->orderByDesc('views')
                ->take(5)
                ->get()
            : collect();

        // Recent Bookings
        $recentBookings = Booking::with(['service', 'provider'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'trendChart',
            'statusChart',
            'categoryChart',
            'deviceChart',
            'providerChart',
            'topProviders',
            'topPages',
            'recentBookings'
        ));
    }

    public function globalSearch(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        if (strlen($q) < 2) {
            return response()->json(['results' => []]);
        }

        $providers = Provider::where('name', 'like', "%{$q}%")
            ->orWhere('district', 'like', "%{$q}%")
            ->take(4)
            ->get()
            ->map(fn ($p) => [
                'type' => 'Provider',
                'title' => $p->name,
                'subtitle' => ($p->district ? $p->district . ', ' : '') . $p->city,
                'url' => route('admin.providers.edit', $p),
            ]);

        $services = Service::with('provider')
            ->where('name', 'like', "%{$q}%")
            ->take(4)
            ->get()
            ->map(fn ($s) => [
                'type' => 'Service',
                'title' => $s->name,
                'subtitle' => ($s->provider->name ?? 'Unassigned') . ' • ' . number_format($s->price_rwf) . ' RWF',
                'url' => route('admin.services.edit', $s),
            ]);

        $bookings = Booking::with('provider')
            ->where('booking_reference', 'like', "%{$q}%")
            ->orWhere('customer_name', 'like', "%{$q}%")
            ->orWhere('customer_phone', 'like', "%{$q}%")
            ->latest()
            ->take(4)
            ->get()
            ->map(fn ($b) => [
                'type' => 'Booking',
                'title' => $b->booking_reference . ' — ' . $b->customer_name,
                'subtitle' => ($b->provider->name ?? '—') . ' • ' . ucfirst($b->status),
                'url' => route('admin.bookings.index', ['search' => $b->booking_reference]),
            ]);

        $users = User::where('name', 'like', "%{$q}%")
            ->orWhere('email', 'like', "%{$q}%")
            ->take(4)
            ->get()
            ->map(fn ($u) => [
                'type' => 'User',
                'title' => $u->name,
                'subtitle' => $u->email,
                'url' => route('admin.users.edit', $u),
            ]);

        return response()->json([
            'results' => $providers->concat($services)->concat($bookings)->concat($users)->values(),
        ]);
    }
}
