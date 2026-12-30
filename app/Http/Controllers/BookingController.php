<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\City;
use App\Models\Provider;
use App\Models\Service;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookingConfirmation;

class BookingController extends Controller
{
    /**
     * Show the booking form
     */
    public function create(Request $request)
    {
        $cityCurrencies = City::with('country')
            ->get()
            ->mapWithKeys(fn ($c) => [strtolower($c->name) => $c->country?->currency ?? 'RWF']);

        $providers = Provider::active()
            ->with(['services' => fn ($q) => $q->active()->with('category')->orderBy('sort_order')->orderBy('name')])
            ->orderBy('name')
            ->get();

        $providersData = $providers->map(function ($p) use ($cityCurrencies) {
            $currency = $cityCurrencies[strtolower($p->city)] ?? 'RWF';
            return [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'address' => $p->address,
                'district' => $p->district,
                'city' => $p->city,
                'latitude' => $p->latitude,
                'longitude' => $p->longitude,
                'currency' => $currency,
                'hours' => Carbon::parse($p->opening_time)->format('g:i A') . ' – ' . Carbon::parse($p->closing_time)->format('g:i A'),
                'services' => $p->services->map(fn ($s) => [
                    'id' => $s->id,
                    'name' => $s->name,
                    'slug' => $s->slug,
                    'description' => $s->description,
                    'category_slug' => $s->category?->slug ?? 'general',
                    'category_name' => $s->category?->name ?? 'General',
                    'duration' => $s->formatted_duration,
                    'price' => (float) $s->price_rwf,
                    'price_formatted' => $s->price_rwf > 0 ? number_format($s->price_rwf) . ' ' . $currency : 'Contact for price',
                ])->values(),
            ];
        })->values();

        $selectedServiceSlug = $request->get('service');
        $selectedService = $selectedServiceSlug
            ? Service::with('provider')->where('slug', $selectedServiceSlug)->active()->first()
            : null;

        $selectedProviderSlug = $request->get('provider');
        $selectedProvider = $selectedProviderSlug
            ? Provider::active()->where('slug', $selectedProviderSlug)->first()
            : ($selectedService?->provider);

        $initialStep = 1;
        if ($selectedService && $selectedProvider) {
            $initialStep = 3;
        } elseif ($selectedProvider) {
            $initialStep = 2;
        }

        $cities = $providers->pluck('city')->filter()->unique()->sort()->values();

        return view('booking.create', compact(
            'providersData',
            'cities',
            'selectedService',
            'selectedProvider',
            'initialStep'
        ));
    }

    /**
     * Store a new booking
     */
    public function store(Request $request)
    {
        \Log::info('Booking Request Initiated', $request->all());
        $validator = Validator::make($request->all(), [
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'booking_date' => 'required|date|after_or_equal:today',
            'booking_time' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            \Log::warning('Booking Validation Failed', $validator->errors()->toArray());
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $service = Service::with('provider')->findOrFail($request->service_id);

        $booking = Booking::create([
            'service_id' => $service->id,
            'provider_id' => $service->provider_id,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'notes' => $request->notes,
            'total_price_rwf' => $service->price_rwf,
            'status' => 'pending',
        ]);

        // Load relationships for email
        $booking->load(['service', 'provider']);

        // Send emails with error handling
        try {
            $ref = $booking->booking_reference;
            \Log::info("[$ref] Starting email notifications");

            // Send email to customer
            \Log::info("[$ref] Attempting to send confirmation email to customer: " . $booking->customer_email);
            Mail::to($booking->customer_email)
                ->send(new BookingConfirmation($booking));
            \Log::info("[$ref] Customer email sent successfully");

            // Notify provider and admin addresses
            $notifyEmails = ['divahousebeauty@gmail.com', 'info@divahousebeauty.com'];
            if ($booking->provider && $booking->provider->email) {
                $notifyEmails[] = $booking->provider->email;
            }
            $notifyEmails = array_unique($notifyEmails);

            \Log::info("[$ref] Attempting to send notification email to provider/admins: " . implode(', ', $notifyEmails));
            Mail::to($notifyEmails)
                ->send(new BookingConfirmation($booking));
            \Log::info("[$ref] Provider/Admin emails sent successfully");
        } catch (\Exception $e) {
            // Log the error but don't fail the booking
            \Log::error("[$ref] Email sending failed: " . $e->getMessage());
            \Log::error("[$ref] Email error trace: " . $e->getTraceAsString());
        }

        $currency = 'RWF';
        if ($booking->provider) {
            $city = City::with('country')->whereRaw('LOWER(name) = ?', [strtolower($booking->provider->city)])->first();
            $currency = $city?->country?->currency ?? 'RWF';
        }

        return response()->json([
            'success' => true,
            'message' => 'Booking confirmed successfully!',
            'booking' => [
                'reference' => $booking->booking_reference,
                'provider' => $booking->provider?->name ?? 'IHURIRO',
                'service' => $service->name,
                'date' => $booking->formatted_date,
                'time' => $booking->formatted_time,
                'price' => $service->price_rwf > 0 ? number_format($service->price_rwf) . ' ' . $currency : 'Contact for price',
            ],
        ]);
    }

    /**
     * Get available time slots for a date
     */
    public function getAvailableSlots(Request $request)
    {
        $date = $request->get('date');
        $serviceId = $request->get('service_id');

        if (!$date || !$serviceId) {
            return response()->json(['slots' => []]);
        }

        $service = Service::with('provider')->find($serviceId);
        if (!$service) {
            return response()->json(['slots' => []]);
        }

        // Business hours: provider's hours or default 8 AM to 6 PM
        $slots = [];
        $startHour = $service->provider && $service->provider->opening_time
            ? (int) Carbon::parse($service->provider->opening_time)->format('G')
            : 8;
        $endHour = $service->provider && $service->provider->closing_time
            ? (int) Carbon::parse($service->provider->closing_time)->format('G')
            : 18;

        // Get booked slots for this date scoped to the provider
        $bookedQuery = Booking::where('booking_date', $date)
            ->whereIn('status', ['pending', 'confirmed']);

        if ($service->provider_id) {
            $bookedQuery->where('provider_id', $service->provider_id);
        }

        $bookedTimes = $bookedQuery->pluck('booking_time')
            ->map(function ($time) {
                return Carbon::parse($time)->format('H:i');
            })
            ->toArray();

        for ($hour = $startHour; $hour < $endHour; $hour++) {
            foreach (['00', '30'] as $minute) {
                $timeSlot = sprintf('%02d:%s', $hour, $minute);
                $displayTime = Carbon::createFromFormat('H:i', $timeSlot)->format('g:i A');
                
                $isAvailable = !in_array($timeSlot, $bookedTimes);
                
                // Don't show past times for today
                if ($date === now()->toDateString()) {
                    $slotTime = Carbon::createFromFormat('Y-m-d H:i', "$date $timeSlot");
                    if ($slotTime->isPast()) {
                        $isAvailable = false;
                    }
                }

                $slots[] = [
                    'time' => $timeSlot,
                    'display' => $displayTime,
                    'available' => $isAvailable,
                ];
            }
        }

        return response()->json(['slots' => $slots]);
    }

    /**
     * Client-level booking lookup page
     */
    public function myBookings(Request $request)
    {
        $bookings = collect();
        $authEmail = auth()->check() ? auth()->user()->email : null;
        $searched = $request->filled('email') || $request->filled('reference') || $authEmail !== null;

        if ($searched) {
            $query = Booking::with(['service', 'provider'])->latest();

            if ($request->filled('reference')) {
                $query->where('booking_reference', strtoupper(trim($request->reference)));
            }

            $lookupEmail = $request->filled('email') ? $request->email : $authEmail;
            if ($lookupEmail) {
                $query->where('customer_email', strtolower(trim($lookupEmail)));
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            $bookings = $query->get();
        }

        return view('booking.my-bookings', compact('bookings', 'searched', 'authEmail'));
    }

    /**
     * Allow a client to cancel their pending/confirmed booking
     */
    public function cancelClientBooking(Request $request, Booking $booking)
    {
        $request->validate([
            'customer_email' => 'required|email',
        ]);

        if (strtolower($booking->customer_email) !== strtolower(trim($request->customer_email))) {
            return back()->with('error', 'Email does not match this booking.');
        }

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->with('error', 'Only pending or confirmed bookings can be cancelled.');
        }

        $booking->update(['status' => 'cancelled']);

        return back()->with('success', "Booking {$booking->booking_reference} has been cancelled.");
    }
}
