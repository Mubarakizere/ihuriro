<?php

namespace App\Http\Controllers;

use App\Models\Provider;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page
     */
    public function index()
    {
        $featuredServices = Service::with('provider')
            ->active()
            ->whereHas('provider', fn ($q) => $q->active())
            ->orderBy('sort_order')
            ->get();

        $providers = Provider::active()
            ->withCount(['services' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('name')
            ->take(6)
            ->get();

        $testimonials = Testimonial::active()
            ->featured()
            ->latest()
            ->take(5)
            ->get();

        return view('home', compact('featuredServices', 'providers', 'testimonials'));
    }
}
