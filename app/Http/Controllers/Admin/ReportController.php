<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ride;
use App\Models\Driver;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function dailyRides(Request $request)
    {
        $date = $request->get('date', today()->format('Y-m-d'));

        $rides = Ride::with(['customer', 'driver'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'total' => $rides->count(),
            'completed' => $rides->where('ride_status', 'completed')->count(),
            'cancelled' => $rides->where('ride_status', 'cancelled')->count(),
            'pending' => $rides->where('ride_status', 'pending')->count(),
            'revenue' => $rides->where('ride_status', 'completed')->sum('actual_fare'),
        ];

        return view('admin.reports.daily', compact('rides', 'summary', 'date'));
    }

    public function monthlyRides(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));

        $rides = Ride::with(['customer', 'driver'])
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'total' => $rides->count(),
            'completed' => $rides->where('ride_status', 'completed')->count(),
            'cancelled' => $rides->where('ride_status', 'cancelled')->count(),
            'revenue' => $rides->where('ride_status', 'completed')->sum('actual_fare'),
            'avg_fare' => $rides->where('ride_status', 'completed')->avg('actual_fare'),
        ];

        $dailyStats = Ride::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN ride_status = "completed" THEN 1 ELSE 0 END) as completed'),
            DB::raw('SUM(CASE WHEN ride_status = "completed" THEN actual_fare ELSE 0 END) as revenue')
        )
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.monthly', compact('rides', 'summary', 'month', 'dailyStats'));
    }

    public function driverPerformance(Request $request)
    {
        $drivers = Driver::withCount(['rides as completed_rides' => function ($query) {
            $query->where('ride_status', 'completed');
        }])
            ->withCount(['rides as total_rides'])
            ->orderBy('completed_rides', 'desc')
            ->paginate(10);

        return view('admin.reports.driver-performance', compact('drivers'));
    }

    public function customerBookings(Request $request)
    {
        $customers = Customer::withCount('rides')
            ->withCount(['rides as completed_rides' => function ($query) {
                $query->where('ride_status', 'completed');
            }])
            ->orderBy('rides_count', 'desc')
            ->paginate(10);

        return view('admin.reports.customer-bookings', compact('customers'));
    }

    public function exportDaily(Request $request)
    {
        $date = $request->get('date', today()->format('Y-m-d'));
        $rides = Ride::with(['customer', 'driver'])
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'desc')
            ->get();

        $csv = "Ride Code,Customer,Driver,Pickup,Destination,Status,Fare\n";
        foreach ($rides as $ride) {
            $driverName = $ride->driver ? $ride->driver->full_name : 'N/A';
            $csv .= $ride->ride_code . ',';
            $csv .= $ride->customer->full_name . ',';
            $csv .= $driverName . ',';
            $csv .= $ride->pickup_location . ',';
            $csv .= $ride->destination . ',';
            $csv .= $ride->statusLabel() . ',';
            $csv .= ($ride->actual_fare ?? '0') . "\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=rides-{$date}.csv",
        ]);
    }
}
