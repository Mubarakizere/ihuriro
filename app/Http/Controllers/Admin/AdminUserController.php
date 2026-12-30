<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $roleCounts = [
            'all' => User::count(),
            'admin' => User::where(fn ($q) => $q->where('role', 'admin')->orWhere('is_admin', true))->count(),
            'provider' => User::where('role', 'provider')->count(),
            'customer' => User::where('role', 'customer')->where('is_admin', false)->count(),
        ];

        $query = User::with('provider');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            match ($request->role) {
                'admin' => $query->where(fn ($q) => $q->where('role', 'admin')->orWhere('is_admin', true)),
                'provider' => $query->where('role', 'provider'),
                'customer' => $query->where('role', 'customer')->where('is_admin', false),
                default => null,
            };
        }

        $users = $query->latest()->paginate(10);

        return view('admin.users.index', compact('users', 'roleCounts'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,customer',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_admin' => $validated['role'] === 'admin',
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $user->load('provider');
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,provider,customer',
        ]);

        if (auth()->id() === $user->id && $validated['role'] !== 'admin') {
            return back()->with('error', 'You cannot remove your own Super Admin role.');
        }

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'is_admin' => $validated['role'] === 'admin',
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        DB::transaction(function () use ($user) {
            if ($user->provider) {
                $user->provider->delete();
            }
            $user->delete();
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    public function toggleAccess(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot revoke your own Super Admin access.');
        }

        $newState = !($user->is_active ?? true);
        $user->update(['is_active' => $newState]);

        $label = $newState ? 'granted' : 'revoked';
        return back()->with('success', "Access {$label} for {$user->name}.");
    }
}
