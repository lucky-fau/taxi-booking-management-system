<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function index()
    {
        $driver = auth()->user()->driver;
        $rides = Ride::where('driver_id', $driver->id)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('driver.rides.index', compact('rides'));
    }

    public function show(Ride $ride)
    {
        if ($ride->driver_id !== auth()->user()->driver->id) {
            abort(403);
        }

        $ride->load(['customer', 'rating']);
        return view('driver.rides.show', compact('ride'));
    }

    public function accept(Ride $ride)
    {
        $driver = auth()->user()->driver;

        if ($ride->driver_id !== $driver->id) {
            abort(403);
        }

        if (!$ride->isPending()) {
            return back()->with('error', 'This ride is no longer available.');
        }

        $ride->update([
            'ride_status' => 'accepted',
            'accepted_at' => now(),
        ]);

        $driver->update(['availability_status' => 'busy']);

        AppNotification::create([
            'user_id' => $ride->customer->user_id,
            'title' => 'Ride Accepted',
            'message' => "Your ride {$ride->ride_code} has been accepted by {$driver->full_name}.",
            'type' => 'ride_update',
        ]);

        return redirect()->route('driver.rides.show', $ride)
            ->with('success', 'Ride accepted successfully.');
    }

    public function reject(Request $request, Ride $ride)
    {
        $driver = auth()->user()->driver;

        if ($ride->driver_id !== $driver->id) {
            abort(403);
        }

        if (!$ride->isPending()) {
            return back()->with('error', 'This ride is no longer available.');
        }

        $ride->update([
            'driver_id' => null,
            'ride_status' => 'pending',
        ]);

        $request->validate(['reason' => 'nullable|string|max:255']);

        return redirect()->route('driver.dashboard')
            ->with('success', 'Ride rejected.');
    }

    public function startRide(Ride $ride)
    {
        $driver = auth()->user()->driver;

        if ($ride->driver_id !== $driver->id) {
            abort(403);
        }

        if (!$ride->isAccepted()) {
            return back()->with('error', 'Ride must be accepted before starting.');
        }

        $ride->update([
            'ride_status' => 'in_progress',
            'started_at' => now(),
        ]);

        AppNotification::create([
            'user_id' => $ride->customer->user_id,
            'title' => 'Ride Started',
            'message' => "Your ride {$ride->ride_code} has started. Driver is on the way.",
            'type' => 'ride_update',
        ]);

        return redirect()->route('driver.rides.show', $ride)
            ->with('success', 'Ride started. Drive safely!');
    }

    public function completeRide(Request $request, Ride $ride)
    {
        $driver = auth()->user()->driver;

        if ($ride->driver_id !== $driver->id) {
            abort(403);
        }

        if (!$ride->isInProgress()) {
            return back()->with('error', 'Ride must be in progress to complete.');
        }

        $validated = $request->validate([
            'actual_fare' => 'required|numeric|min:0',
            'distance_km' => 'nullable|numeric|min:0',
        ]);

        $ride->update([
            'ride_status' => 'completed',
            'actual_fare' => $validated['actual_fare'],
            'distance_km' => $validated['distance_km'] ?? $ride->distance_km,
            'completed_at' => now(),
        ]);

        $driver->increment('total_rides');
        $driver->increment('total_earnings', $validated['actual_fare']);
        $driver->update(['availability_status' => 'available']);

        $ride->customer->increment('total_rides');

        AppNotification::create([
            'user_id' => $ride->customer->user_id,
            'title' => 'Ride Completed',
            'message' => "Your ride {$ride->ride_code} has been completed. Fare: RWF " . number_format($validated['actual_fare'], 0) . ". Please rate your experience.",
            'type' => 'ride_update',
        ]);

        return redirect()->route('driver.rides.show', $ride)
            ->with('success', 'Ride completed successfully!');
    }

    public function history()
    {
        $driver = auth()->user()->driver;
        $rides = Ride::where('driver_id', $driver->id)
            ->whereIn('ride_status', ['completed', 'cancelled'])
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('driver.rides.history', compact('rides'));
    }
}
