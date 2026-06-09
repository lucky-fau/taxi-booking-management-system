<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DriverController extends Controller
{
    public function index()
    {
        $drivers = Driver::with('user')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:users,email',
            'license_number' => 'required|string|unique:drivers,license_number',
            'vehicle_type' => 'required|string',
            'vehicle_plate' => 'required|string|unique:drivers,vehicle_plate',
            'vehicle_color' => 'nullable|string',
            'vehicle_year' => 'nullable|integer|min:1990|max:2030',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name' => $validated['full_name'],
            'username' => 'DRV' . strtoupper(Str::random(6)),
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => bcrypt($password),
            'role' => 'driver',
        ]);

        $driverCode = 'DRV-' . strtoupper(Str::random(8));

        Driver::create([
            'user_id' => $user->id,
            'driver_code' => $driverCode,
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'license_number' => $validated['license_number'],
            'vehicle_type' => $validated['vehicle_type'],
            'vehicle_plate' => $validated['vehicle_plate'],
            'vehicle_color' => $validated['vehicle_color'] ?? null,
            'vehicle_year' => $validated['vehicle_year'] ?? null,
        ]);

        ActivityLog::log('Created Driver', "Created driver: {$validated['full_name']}");

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver created successfully. Login credentials: Email: ' . $validated['email'] . ', Password: ' . $password);
    }

    public function show(Driver $driver)
    {
        $driver->load(['user', 'rides' => function ($query) {
            $query->latest()->take(20);
        }]);

        return view('admin.drivers.show', compact('driver'));
    }

    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'license_number' => 'required|string|unique:drivers,license_number,' . $driver->id,
            'vehicle_type' => 'required|string',
            'vehicle_plate' => 'required|string|unique:drivers,vehicle_plate,' . $driver->id,
            'vehicle_color' => 'nullable|string',
            'vehicle_year' => 'nullable|integer|min:1990|max:2030',
            'availability_status' => 'required|in:available,busy,offline',
            'is_verified' => 'boolean',
        ]);

        $driver->update($validated);

        $driver->user->update([
            'name' => $validated['full_name'],
            'phone' => $validated['phone'],
        ]);

        ActivityLog::log('Updated Driver', "Updated driver: {$validated['full_name']}");

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver updated successfully.');
    }

    public function destroy(Driver $driver)
    {
        $name = $driver->full_name;
        $driver->user->delete();
        $driver->delete();

        ActivityLog::log('Deleted Driver', "Deleted driver: {$name}");

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver deleted successfully.');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        $drivers = Driver::with('user')
            ->where('full_name', 'like', "%{$search}%")
            ->orWhere('driver_code', 'like', "%{$search}%")
            ->orWhere('phone', 'like', "%{$search}%")
            ->orWhere('vehicle_plate', 'like', "%{$search}%")
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.drivers.index', compact('drivers'));
    }
}
