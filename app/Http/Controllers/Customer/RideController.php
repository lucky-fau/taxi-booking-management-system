<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Driver;
use App\Models\RideRating;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RideController extends Controller
{
    public function create()
    {
        return view('customer.rides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pickup_location' => 'required|string|max:500',
            'destination' => 'required|string|max:500',
            'ride_date' => 'required|date|after_or_equal:today',
            'ride_time' => 'required|date_format:H:i',
            'pickup_latitude' => 'nullable|numeric',
            'pickup_longitude' => 'nullable|numeric',
            'destination_latitude' => 'nullable|numeric',
            'destination_longitude' => 'nullable|numeric',
            'distance_km' => 'nullable|numeric|min:0',
        ]);

        $customer = auth()->user()->customer;

        $estimatedFare = $this->calculateFare(
            $validated['distance_km'] ?? 5
        );

        $availableDriver = Driver::where('availability_status', 'available')
            ->where('is_verified', true)
            ->inRandomOrder()
            ->first();

        $rideCode = 'RIDE-' . strtoupper(Str::random(8));

        $ride = Ride::create([
            'ride_code' => $rideCode,
            'customer_id' => $customer->id,
            'driver_id' => $availableDriver?->id,
            'pickup_location' => $validated['pickup_location'],
            'destination' => $validated['destination'],
            'pickup_latitude' => $validated['pickup_latitude'] ?? null,
            'pickup_longitude' => $validated['pickup_longitude'] ?? null,
            'destination_latitude' => $validated['destination_latitude'] ?? null,
            'destination_longitude' => $validated['destination_longitude'] ?? null,
            'ride_date' => $validated['ride_date'],
            'ride_time' => $validated['ride_time'],
            'estimated_fare' => $estimatedFare,
            'distance_km' => $validated['distance_km'] ?? 5,
            'ride_status' => $availableDriver ? 'accepted' : 'pending',
            'accepted_at' => $availableDriver ? now() : null,
        ]);

        if ($availableDriver) {
            $availableDriver->update(['availability_status' => 'busy']);

            AppNotification::create([
                'user_id' => $availableDriver->user_id,
                'title' => 'New Ride Assigned',
                'message' => "New ride from {$validated['pickup_location']} to {$validated['destination']}. Estimated fare: RWF " . number_format($estimatedFare, 0),
                'type' => 'ride_update',
            ]);
        }

        AppNotification::create([
            'user_id' => auth()->id(),
            'title' => 'Ride Booked Successfully',
            'message' => "Your ride {$rideCode} has been booked. " . ($availableDriver ? 'A driver has been assigned.' : 'We are finding a driver for you.'),
            'type' => 'booking',
        ]);

        return redirect()->route('customer.rides.show', $ride)
            ->with('success', 'Ride booked successfully!');
    }

    public function show(Ride $ride)
    {
        if ($ride->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        $ride->load(['driver', 'rating']);
        return view('customer.rides.show', compact('ride'));
    }

    public function history()
    {
        $customer = auth()->user()->customer;
        $rides = Ride::where('customer_id', $customer->id)
            ->with('driver')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('customer.rides.history', compact('rides'));
    }

    public function cancel(Request $request, Ride $ride)
    {
        if ($ride->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        if (!in_array($ride->ride_status, ['pending', 'accepted'])) {
            return back()->with('error', 'This ride cannot be cancelled.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        $ride->update([
            'ride_status' => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'] ?? 'Cancelled by customer',
        ]);

        if ($ride->driver) {
            $ride->driver->update(['availability_status' => 'available']);

            AppNotification::create([
                'user_id' => $ride->driver->user_id,
                'title' => 'Ride Cancelled',
                'message' => "Ride {$ride->ride_code} has been cancelled by the customer.",
                'type' => 'ride_update',
            ]);
        }

        return redirect()->route('customer.rides.history')
            ->with('success', 'Ride cancelled successfully.');
    }

    public function rate(Request $request, Ride $ride)
    {
        if ($ride->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        if (!$ride->isCompleted()) {
            return back()->with('error', 'You can only rate completed rides.');
        }

        if ($ride->rating) {
            return back()->with('error', 'You have already rated this ride.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        RideRating::create([
            'ride_id' => $ride->id,
            'customer_id' => auth()->user()->customer->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        if ($ride->driver) {
            $avgRating = RideRating::whereHas('ride', function ($query) use ($ride) {
                $query->where('driver_id', $ride->driver_id);
            })->avg('rating');

            $ride->driver->update(['rating' => round($avgRating, 2)]);
        }

        return redirect()->route('customer.rides.show', $ride)
            ->with('success', 'Thank you for your rating!');
    }

    public function track(Ride $ride)
    {
        if ($ride->customer_id !== auth()->user()->customer->id) {
            abort(403);
        }

        return view('customer.rides.track', compact('ride'));
    }

    private function calculateFare(float $distanceKm): float
    {
        $baseFare = 1500;
        $perKmRate = 500;
        return $baseFare + ($distanceKm * $perKmRate);
    }
}
