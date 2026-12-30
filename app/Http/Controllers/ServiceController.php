<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Country;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display all services with Country, City, and Provider filtering
     */
    public function index(Request $request)
    {
        $selectedCity = $request->filled('city_id')
            ? City::with('country')->find($request->city_id)
            : null;

        $selectedCountry = $request->filled('country_id')
            ? Country::find($request->country_id)
            : ($selectedCity?->country);

        $activeCurrency = $selectedCity?->country?->currency
            ?? $selectedCountry?->currency
            ?? 'RWF';

        $query = Service::with(['provider', 'category', 'cities.country'])
            ->active()
            ->where(function ($q) {
                $q->whereNull('provider_id')
                    ->orWhereHas('provider', fn ($pq) => $pq->active());
            })
            ->orderBy('sort_order');

        if ($request->filled('provider')) {
            $query->whereHas('provider', fn ($q) => $q->where('slug', $request->provider));
        }

        if ($selectedCity) {
            $query->whereHas('cities', function ($c) use ($selectedCity) {
                $c->where('cities.id', $selectedCity->id)
                    ->whereNotNull('city_service.price_rwf');
            });
        } elseif ($selectedCountry) {
            $query->whereHas('cities', function ($c) use ($selectedCountry) {
                $c->where('country_id', $selectedCountry->id)
                    ->whereNotNull('city_service.price_rwf');
            });
        }

        $services = $query->get()->groupBy(fn ($s) => $s->category?->slug ?? 'general');
        $providers = Provider::active()->orderBy('name')->get();
        $selectedProviderSlug = $request->get('provider');

        $countries = Country::where('is_active', true)
            ->with(['cities' => fn ($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        $categoryLabels = [
            'waxing' => 'Waxing Services',
            'makeup' => 'Makeup & Beauty',
            'lashes' => 'Lash Extensions',
            'nails' => 'Nail Services',
            'hair' => 'Hair Services',
            'tattoo' => 'Tattoo',
            'piercing' => 'Piercing',
        ];

        return view('services.index', compact(
            'services',
            'providers',
            'selectedProviderSlug',
            'countries',
            'selectedCountry',
            'selectedCity',
            'activeCurrency',
            'categoryLabels'
        ));
    }

    /**
     * Display a single service
     */
    public function show(string $slug)
    {
        $service = Service::with(['provider', 'category', 'cities.country'])
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        $relatedServices = Service::with(['provider', 'category'])
            ->active()
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();

        return view('services.show', compact('service', 'relatedServices'));
    }
}
