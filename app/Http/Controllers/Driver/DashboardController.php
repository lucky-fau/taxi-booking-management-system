<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $driver = auth()->user()->driver;

        if (!$driver) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Driver profile not found. Please contact support.']);
        }

        $pendingRides = Ride::where('driver_id', $driver->id)
            ->where('ride_status', 'pending')
            ->count();

        $assignedRides = Ride::where('driver_id', $driver->id)
            ->whereIn('ride_status', ['accepted', 'in_progress'])
            ->count();

        $completedTrips = Ride::where('driver_id', $driver->id)
            ->where('ride_status', 'completed')
            ->count();

        $totalEarnings = Ride::where('driver_id', $driver->id)
            ->where('ride_status', 'completed')
            ->sum('actual_fare');

        $todayEarnings = Ride::where('driver_id', $driver->id)
            ->where('ride_status', 'completed')
            ->whereDate('completed_at', today())
            ->sum('actual_fare');

        $todayRides = Ride::where('driver_id', $driver->id)
            ->whereDate('created_at', today())
            ->orderBy('created_at', 'desc')
            ->get();

        $recentRides = Ride::where('driver_id', $driver->id)
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $newRideRequests = Ride::where('driver_id', $driver->id)
            ->where('ride_status', 'pending')
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get();

        $notifications = AppNotification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $unreadCount = AppNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return view('driver.dashboard', compact(
            'driver',
            'pendingRides',
            'assignedRides',
            'completedTrips',
            'totalEarnings',
            'todayEarnings',
            'todayRides',
            'recentRides',
            'newRideRequests',
            'notifications',
            'unreadCount'
        ));
    }

    public function updateAvailability(Request $request)
    {
        $request->validate([
            'status' => 'required|in:available,busy,offline',
        ]);

        $driver = auth()->user()->driver;
        $driver->update(['availability_status' => $request->status]);

        return back()->with('success', 'Availability status updated to ' . ucfirst($request->status) . '.');
    }
}
