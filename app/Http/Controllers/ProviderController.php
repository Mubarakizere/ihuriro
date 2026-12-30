<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    /**
     * Display all active service providers, sorted by distance if coordinates are given.
     */
    public function index(Request $request)
    {
        $lat = $request->filled('lat') ? (float) $request->lat : null;
        $lng = $request->filled('lng') ? (float) $request->lng : null;

        $query = Provider::active()->withCount(['services' => function ($q) {
            $q->where('is_active', true);
        }]);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%");
            });
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($lat !== null && $lng !== null) {
            $query->nearby($lat, $lng);
        } else {
            $query->orderBy('name');
        }

        $providers = $query->get();
        $districts = Provider::active()->whereNotNull('district')->distinct()->pluck('district');

        return view('providers.index', compact('providers', 'districts', 'lat', 'lng'));
    }

    /**
     * Display a single provider storefront and their services.
     */
    public function show(string $slug)
    {
        $provider = Provider::active()
            ->where('slug', $slug)
            ->firstOrFail();

        $services = $provider->services()
            ->with('category')
            ->active()
            ->orderBy('sort_order')
            ->get()
            ->groupBy(fn ($s) => $s->category?->slug ?? 'general');

        $categoryLabels = [
            'waxing' => 'Waxing Services',
            'makeup' => 'Makeup & Beauty',
            'lashes' => 'Lash Extensions',
            'nails' => 'Nail Services',
            'hair' => 'Hair Services',
            'tattoo' => 'Tattoo',
            'piercing' => 'Piercing',
        ];

        return view('providers.show', compact('provider', 'services', 'categoryLabels'));
    }
}
