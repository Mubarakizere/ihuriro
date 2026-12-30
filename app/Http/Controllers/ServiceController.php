<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display paginated services with Country, City, Category, and Provider filtering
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
            ->orderBy('sort_order')
            ->orderBy('name');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($cq) => $cq->where('slug', $request->category));
        }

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

        $services = $query->paginate(12);
        $categories = Category::orderBy('name')->get();
        $providers = Provider::active()->orderBy('name')->get();
        $selectedProviderSlug = $request->get('provider');
        $selectedCategorySlug = $request->get('category');

        $countries = Country::where('is_active', true)
            ->with(['cities' => fn ($q) => $q->where('is_active', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('services.index', compact(
            'services',
            'categories',
            'providers',
            'selectedProviderSlug',
            'selectedCategorySlug',
            'countries',
            'selectedCountry',
            'selectedCity',
            'activeCurrency'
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
