<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProviderServiceController extends Controller
{
    public function index(Request $request)
    {
        $provider = auth()->user()->provider;
        $query = $provider->services()->with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $services = $query->orderBy('sort_order')->orderBy('name')->paginate(10);
        $categories = Category::orderBy('name')->get();
        $categoryCounts = $provider->services()
            ->select('category_id', DB::raw('COUNT(*) as total'))
            ->groupBy('category_id')
            ->pluck('total', 'category_id');

        return view('provider.services.index', compact('provider', 'services', 'categories', 'categoryCounts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('provider.services.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $provider = auth()->user()->provider;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'duration_minutes' => 'required|integer|min:1',
            'price_rwf' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $baseSlug = Str::slug($validated['name'] . '-' . $provider->slug);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $provider->services()->create([
            ...$validated,
            'slug' => $slug,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()->route('provider.services.index')
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $provider = auth()->user()->provider;
        abort_if($service->provider_id !== $provider->id, 403);

        $categories = Category::orderBy('name')->get();
        return view('provider.services.edit', compact('service', 'categories'));
    }

    public function update(Request $request, Service $service)
    {
        $provider = auth()->user()->provider;
        abort_if($service->provider_id !== $provider->id, 403);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'duration_minutes' => 'required|integer|min:1',
            'price_rwf' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($service->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name'] . '-' . $provider->slug);
            $slug = $baseSlug;
            $counter = 1;
            while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        $service->update($validated);

        return redirect()->route('provider.services.index')
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $provider = auth()->user()->provider;
        abort_if($service->provider_id !== $provider->id, 403);

        $service->delete();

        return redirect()->route('provider.services.index')
            ->with('success', 'Service deleted successfully.');
    }

    public function toggleActive(Service $service)
    {
        $provider = auth()->user()->provider;
        abort_if($service->provider_id !== $provider->id, 403);

        $service->update(['is_active' => !$service->is_active]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $service->is_active,
            ]);
        }

        return redirect()->route('provider.services.index')
            ->with('success', 'Service status updated.');
    }
}
