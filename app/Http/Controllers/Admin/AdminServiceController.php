<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminServiceController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $providersList = Provider::orderBy('name')->get();
        $districts = Provider::whereNotNull('district')->distinct()->pluck('district');

        // Level 2: Inside a specific Provider Folder
        if ($request->filled('provider_id')) {
            $currentProvider = Provider::findOrFail($request->provider_id);

            $categoryCounts = Service::where('provider_id', $currentProvider->id)
                ->select('category_id', DB::raw('COUNT(*) as total'))
                ->groupBy('category_id')
                ->pluck('total', 'category_id');

            $query = Service::with(['provider', 'category'])
                ->where('provider_id', $currentProvider->id);

            if ($request->filled('search')) {
                $query->where('name', 'like', '%' . $request->search . '%');
            }

            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            $services = $query->orderBy('sort_order')->orderBy('name')->paginate(10);

            return view('admin.services.index', [
                'mode' => 'folder',
                'currentProvider' => $currentProvider,
                'categoryCounts' => $categoryCounts,
                'services' => $services,
                'categories' => $categories,
                'providers' => $providersList,
                'districts' => $districts,
            ]);
        }

        // Global Flat / Search View
        if ($request->filled('search') || $request->filled('category') || $request->get('view') === 'all') {
            $query = Service::with(['provider', 'category']);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhereHas('provider', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            }

            if ($request->filled('category')) {
                $query->where('category_id', $request->category);
            }

            $services = $query->orderBy('sort_order')->orderBy('name')->paginate(10);

            return view('admin.services.index', [
                'mode' => 'flat',
                'services' => $services,
                'categories' => $categories,
                'providers' => $providersList,
                'districts' => $districts,
            ]);
        }

        // Level 1: Provider Folders View (Default for 100+ providers)
        $folderQuery = Provider::withCount([
            'services',
            'services as active_services_count' => fn ($q) => $q->where('is_active', true),
        ]);

        if ($request->filled('folder_search')) {
            $fs = $request->folder_search;
            $folderQuery->where(function ($q) use ($fs) {
                $q->where('name', 'like', "%{$fs}%")
                    ->orWhere('district', 'like', "%{$fs}%")
                    ->orWhere('address', 'like', "%{$fs}%");
            });
        }

        if ($request->filled('district')) {
            $folderQuery->where('district', $request->district);
        }

        $providerFolders = $folderQuery->orderBy('name')->paginate(24);

        // Load category breakdown for the visible folders in a single query
        $providerIds = $providerFolders->pluck('id');
        $categoryBreakdown = Service::query()
            ->join('categories', 'services.category_id', '=', 'categories.id')
            ->whereIn('services.provider_id', $providerIds)
            ->select('services.provider_id', 'categories.name as category_name', DB::raw('COUNT(*) as total'))
            ->groupBy('services.provider_id', 'categories.name')
            ->get()
            ->groupBy('provider_id');

        return view('admin.services.index', [
            'mode' => 'folders',
            'providerFolders' => $providerFolders,
            'categoryBreakdown' => $categoryBreakdown,
            'categories' => $categories,
            'providers' => $providersList,
            'districts' => $districts,
        ]);
    }

    public function create(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $providers = Provider::orderBy('name')->get();
        $selectedProviderId = $request->get('provider_id');

        return view('admin.services.create', compact('categories', 'providers', 'selectedProviderId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'duration_minutes' => 'required|integer|min:1',
            'price_rwf' => 'required|numeric|min:0',
            'icon' => 'nullable|string|max:50',
            'is_active' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        $provider = Provider::findOrFail($validated['provider_id']);
        $baseSlug = Str::slug($validated['name'] . '-' . $provider->slug);
        $slug = $baseSlug;
        $counter = 1;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Service::create($validated);

        return redirect()->route('admin.services.index', ['provider_id' => $provider->id])
            ->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        $categories = Category::orderBy('name')->get();
        $providers = Provider::orderBy('name')->get();
        return view('admin.services.edit', compact('service', 'categories', 'providers'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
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
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }
            $validated['slug'] = $slug;
        }

        $service->update($validated);

        return redirect()->route('admin.services.index', ['provider_id' => $service->provider_id])
            ->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $providerId = $service->provider_id;
        $service->delete();

        return redirect()->route('admin.services.index', $providerId ? ['provider_id' => $providerId] : [])
            ->with('success', 'Service deleted successfully.');
    }

    public function toggleActive(Service $service)
    {
        $service->update(['is_active' => !$service->is_active]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $service->is_active,
            ]);
        }

        return back()->with('success', 'Service status updated.');
    }

    public function copyFromProvider(Request $request)
    {
        $validated = $request->validate([
            'target_provider_id' => 'required|exists:providers,id',
            'source_provider_id' => 'required|exists:providers,id|different:target_provider_id',
        ]);

        $target = Provider::findOrFail($validated['target_provider_id']);
        $sourceServices = Service::where('provider_id', $validated['source_provider_id'])->get();
        $existingNames = Service::where('provider_id', $target->id)->pluck('name')->map(fn ($n) => strtolower($n))->toArray();

        $copied = 0;
        foreach ($sourceServices as $src) {
            if (in_array(strtolower($src->name), $existingNames)) {
                continue;
            }

            $baseSlug = Str::slug($src->name . '-' . $target->slug);
            $slug = $baseSlug;
            $counter = 1;
            while (Service::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            Service::create([
                'provider_id' => $target->id,
                'category_id' => $src->category_id,
                'name' => $src->name,
                'slug' => $slug,
                'description' => $src->description,
                'duration_minutes' => $src->duration_minutes,
                'price_rwf' => $src->price_rwf,
                'icon' => $src->icon,
                'is_active' => true,
                'sort_order' => $src->sort_order,
            ]);
            $copied++;
        }

        return redirect()->route('admin.services.index', ['provider_id' => $target->id])
            ->with('success', "Copied {$copied} services into {$target->name}. You can now adjust their prices.");
    }
}
