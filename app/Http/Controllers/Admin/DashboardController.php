<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\Customer;
use App\Models\Ride;
use App\Models\User;
use App\Models\AppNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDrivers = Driver::count();
        $totalCustomers = Customer::count();
        $totalRides = Ride::count();
        $activeDrivers = Driver::where('availability_status', 'available')->count();
        $todayBookings = Ride::whereDate('created_at', today())->count();
        $pendingRides = Ride::where('ride_status', 'pending')->count();
        $completedRides = Ride::where('ride_status', 'completed')->count();

        $revenue = Ride::where('ride_status', 'completed')->sum('actual_fare');
        $todayRevenue = Ride::where('ride_status', 'completed')->whereDate('completed_at', today())->sum('actual_fare');

        $recentRides = Ride::with(['customer', 'driver'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $weeklyRides = Ride::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total')
        )
            ->whereBetween('created_at', [now()->subDays(7), now()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $topDrivers = Driver::orderBy('total_rides', 'desc')
            ->take(5)
            ->get();

        $recentNotifications = AppNotification::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalDrivers',
            'totalCustomers',
            'totalRides',
            'activeDrivers',
            'todayBookings',
            'pendingRides',
            'completedRides',
            'revenue',
            'todayRevenue',
            'recentRides',
            'weeklyRides',
            'topDrivers',
            'recentNotifications'
        ));
    }
}
