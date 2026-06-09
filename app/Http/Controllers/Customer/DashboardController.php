<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\AppNotification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $customer = auth()->user()->customer;

        if (!$customer) {
            auth()->logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Customer profile not found. Please contact support.']);
        }

        $totalRides = Ride::where('customer_id', $customer->id)->count();
        $completedRides = Ride::where('customer_id', $customer->id)
            ->where('ride_status', 'completed')
            ->count();
        $activeRides = Ride::where('customer_id', $customer->id)
            ->whereIn('ride_status', ['pending', 'accepted', 'in_progress'])
            ->count();

        $recentRides = Ride::where('customer_id', $customer->id)
            ->with('driver')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $activeRide = Ride::where('customer_id', $customer->id)
            ->whereIn('ride_status', ['accepted', 'in_progress'])
            ->with('driver')
            ->first();

        $notifications = AppNotification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $unreadCount = AppNotification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return view('customer.dashboard', compact(
            'customer',
            'totalRides',
            'completedRides',
            'activeRides',
            'recentRides',
            'activeRide',
            'notifications',
            'unreadCount'
        ));
    }
}
