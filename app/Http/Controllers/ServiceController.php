<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display all services
     */
    public function index(Request $request)
    {
        $query = Service::with('provider')
            ->active()
            ->whereHas('provider', fn ($q) => $q->active())
            ->orderBy('sort_order');

        if ($request->filled('provider')) {
            $query->whereHas('provider', fn ($q) => $q->where('slug', $request->provider));
        }

        $services = $query->get()->groupBy('category');
        $providers = Provider::active()->orderBy('name')->get();
        $selectedProviderSlug = $request->get('provider');
        
        $categoryLabels = [
            'waxing' => 'Waxing Services',
            'makeup' => 'Makeup & Beauty',
            'lashes' => 'Lash Extensions',
            'nails' => 'Nail Services',
            'hair' => 'Hair Services',
            'tattoo' => 'Tattoo',
            'piercing' => 'Piercing',
        ];

        return view('services.index', compact('services', 'providers', 'selectedProviderSlug', 'categoryLabels'));
    }

    /**
     * Display a single service
     */
    public function show(string $slug)
    {
        $service = Service::with('provider')->where('slug', $slug)->active()->firstOrFail();
        
        $relatedServices = Service::with('provider')
            ->active()
            ->where('category', $service->category)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'relatedServices'));
    }
}
