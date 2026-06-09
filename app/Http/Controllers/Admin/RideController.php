<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\ActivityLog;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class RideController extends Controller
{
    public function index()
    {
        $rides = Ride::with(['customer', 'driver'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.rides.index', compact('rides'));
    }

    public function show(Ride $ride)
    {
        $ride->load(['customer.user', 'driver.user', 'rating']);
        return view('admin.rides.show', compact('ride'));
    }

    public function assignDriver(Request $request, Ride $ride)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:drivers,id',
        ]);

        $driver = Driver::findOrFail($validated['driver_id']);

        if (!$driver->isAvailable()) {
            return back()->with('error', 'Selected driver is not available.');
        }

        $ride->update([
            'driver_id' => $driver->id,
            'ride_status' => 'accepted',
            'accepted_at' => now(),
        ]);

        $driver->update(['availability_status' => 'busy']);

        AppNotification::create([
            'user_id' => $driver->user_id,
            'title' => 'New Ride Assigned',
            'message' => "You have been assigned a new ride from {$ride->pickup_location} to {$ride->destination}.",
            'type' => 'ride_update',
        ]);

        ActivityLog::log('Assigned Driver', "Assigned driver {$driver->full_name} to ride {$ride->ride_code}");

        return redirect()->route('admin.rides.show', $ride)
            ->with('success', 'Driver assigned successfully.');
    }

    public function cancel(Request $request, Ride $ride)
    {
        $validated = $request->validate([
            'cancellation_reason' => 'required|string|max:500',
        ]);

        $ride->update([
            'ride_status' => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'],
        ]);

        if ($ride->driver) {
            $ride->driver->update(['availability_status' => 'available']);

            AppNotification::create([
                'user_id' => $ride->driver->user_id,
                'title' => 'Ride Cancelled',
                'message' => "Ride {$ride->ride_code} has been cancelled. Reason: {$validated['cancellation_reason']}",
                'type' => 'ride_update',
            ]);
        }

        ActivityLog::log('Cancelled Ride', "Cancelled ride {$ride->ride_code}");

        return redirect()->route('admin.rides.show', $ride)
            ->with('success', 'Ride cancelled successfully.');
    }

    public function getAvailableDrivers()
    {
        $drivers = Driver::where('availability_status', 'available')
            ->where('is_verified', true)
            ->get(['id', 'full_name', 'vehicle_type', 'vehicle_plate', 'rating']);

        return response()->json($drivers);
    }

    public function getDriver(Request $request)
    {
        $request->validate(['driver_id' => 'required|exists:drivers,id']);
        $driver = Driver::find($request->driver_id);
        return response()->json($driver);
    }
}
