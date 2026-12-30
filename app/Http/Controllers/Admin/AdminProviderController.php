<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminProviderController extends Controller
{
    public function index(Request $request)
    {
        $query = Provider::with('user')->withCount(['services', 'bookings']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%")
                    ->orWhere('district', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('district')) {
            $query->where('district', $request->district);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $providers = $query->latest()->paginate(15);
        $districts = Provider::whereNotNull('district')->distinct()->pluck('district');

        return view('admin.providers.index', compact('providers', 'districts'));
    }

    public function create()
    {
        return view('admin.providers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'owner_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:255',
            'district' => 'nullable|string|max:100',
            'city' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ]);

        DB::transaction(function () use ($validated, $request) {
            $user = User::create([
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
                'password' => Hash::make($validated['password']),
                'is_admin' => false,
                'role' => 'provider',
            ]);

            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (Provider::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            Provider::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? $validated['owner_email'],
                'address' => $validated['address'],
                'district' => $validated['district'] ?? null,
                'city' => $validated['city'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'opening_time' => $validated['opening_time'] . ':00',
                'closing_time' => $validated['closing_time'] . ':00',
                'is_active' => $request->boolean('is_active', true),
                'is_verified' => $request->boolean('is_verified', true),
            ]);
        });

        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider and login account created successfully.');
    }

    public function edit(Provider $provider)
    {
        $provider->load('user');
        return view('admin.providers.edit', compact('provider'));
    }

    public function update(Request $request, Provider $provider)
    {
        $validated = $request->validate([
            'owner_name' => 'required|string|max:255',
            'owner_email' => ['required', 'email', Rule::unique('users', 'email')->ignore($provider->user_id)],
            'password' => 'nullable|string|min:6',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string|max:255',
            'district' => 'nullable|string|max:100',
            'city' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'opening_time' => 'required|date_format:H:i',
            'closing_time' => 'required|date_format:H:i|after:opening_time',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ]);

        DB::transaction(function () use ($validated, $request, $provider) {
            $userData = [
                'name' => $validated['owner_name'],
                'email' => $validated['owner_email'],
            ];
            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }
            $provider->user->update($userData);

            $providerData = [
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'email' => $validated['email'] ?? $validated['owner_email'],
                'address' => $validated['address'],
                'district' => $validated['district'] ?? null,
                'city' => $validated['city'],
                'latitude' => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'opening_time' => $validated['opening_time'] . ':00',
                'closing_time' => $validated['closing_time'] . ':00',
                'is_active' => $request->boolean('is_active'),
                'is_verified' => $request->boolean('is_verified'),
            ];

            if ($provider->name !== $validated['name']) {
                $baseSlug = Str::slug($validated['name']);
                $slug = $baseSlug;
                $counter = 1;
                while (Provider::where('slug', $slug)->where('id', '!=', $provider->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter++;
                }
                $providerData['slug'] = $slug;
            }

            $provider->update($providerData);
        });

        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider updated successfully.');
    }

    public function destroy(Provider $provider)
    {
        DB::transaction(function () use ($provider) {
            $user = $provider->user;
            $provider->delete();
            if ($user && !$user->isAdmin()) {
                $user->delete();
            }
        });

        return redirect()->route('admin.providers.index')
            ->with('success', 'Service provider deleted successfully.');
    }

    public function toggleActive(Provider $provider)
    {
        $provider->update(['is_active' => !$provider->is_active]);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'is_active' => $provider->is_active,
            ]);
        }

        return redirect()->route('admin.providers.index')
            ->with('success', 'Provider status updated.');
    }
}
