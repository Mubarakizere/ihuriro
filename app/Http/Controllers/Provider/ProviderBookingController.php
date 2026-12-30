<?php

namespace App\Http\Controllers\Provider;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class ProviderBookingController extends Controller
{
    public function index(Request $request)
    {
        $provider = auth()->user()->provider;
        $query = $provider->bookings()->with('service');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('booking_reference', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings = $query->latest()->paginate(20);

        return view('provider.bookings.index', compact('provider', 'bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $provider = auth()->user()->provider;
        abort_if($booking->provider_id !== $provider->id, 403);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,completed,cancelled',
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Booking {$booking->booking_reference} updated to {$validated['status']}.");
    }
}
