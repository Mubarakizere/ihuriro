<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProviderProfileController extends Controller
{
    public function edit()
    {
        $provider = auth()->user()->provider;
        return view('provider.profile.edit', compact('provider'));
    }

    public function update(Request $request)
    {
        $provider = auth()->user()->provider;

        $validated = $request->validate([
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
        ]);

        $validated['opening_time'] .= ':00';
        $validated['closing_time'] .= ':00';

        $provider->update($validated);

        return redirect()->route('provider.profile.edit')
            ->with('success', 'Salon profile updated successfully.');
    }
}
