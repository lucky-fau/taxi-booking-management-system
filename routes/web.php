<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DriverController as AdminDriverController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\RideController as AdminRideController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Driver\DashboardController as DriverDashboardController;
use App\Http\Controllers\Driver\RideController as DriverRideController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\RideController as CustomerRideController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($user->isDriver()) {
        return redirect()->route('driver.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Notifications
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('mark-read');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('unread-count');
    });
});

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Drivers
    Route::prefix('drivers')->name('drivers.')->group(function () {
        Route::get('/', [AdminDriverController::class, 'index'])->name('index');
        Route::get('/create', [AdminDriverController::class, 'create'])->name('create');
        Route::post('/', [AdminDriverController::class, 'store'])->name('store');
        Route::get('/search', [AdminDriverController::class, 'search'])->name('search');
        Route::get('/{driver}', [AdminDriverController::class, 'show'])->name('show');
        Route::get('/{driver}/edit', [AdminDriverController::class, 'edit'])->name('edit');
        Route::put('/{driver}', [AdminDriverController::class, 'update'])->name('update');
        Route::delete('/{driver}', [AdminDriverController::class, 'destroy'])->name('destroy');
    });

    // Customers
    Route::prefix('customers')->name('customers.')->group(function () {
        Route::get('/', [AdminCustomerController::class, 'index'])->name('index');
        Route::get('/create', [AdminCustomerController::class, 'create'])->name('create');
        Route::post('/', [AdminCustomerController::class, 'store'])->name('store');
        Route::get('/search', [AdminCustomerController::class, 'search'])->name('search');
        Route::get('/{customer}', [AdminCustomerController::class, 'show'])->name('show');
        Route::get('/{customer}/edit', [AdminCustomerController::class, 'edit'])->name('edit');
        Route::put('/{customer}', [AdminCustomerController::class, 'update'])->name('update');
        Route::delete('/{customer}', [AdminCustomerController::class, 'destroy'])->name('destroy');
    });

    // Rides
    Route::prefix('rides')->name('rides.')->group(function () {
        Route::get('/', [AdminRideController::class, 'index'])->name('index');
        Route::get('/{ride}', [AdminRideController::class, 'show'])->name('show');
        Route::post('/{ride}/assign-driver', [AdminRideController::class, 'assignDriver'])->name('assign-driver');
        Route::post('/{ride}/cancel', [AdminRideController::class, 'cancel'])->name('cancel');
        Route::get('/available-drivers', [AdminRideController::class, 'getAvailableDrivers'])->name('available-drivers');
        Route::get('/get-driver', [AdminRideController::class, 'getDriver'])->name('get-driver');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::get('/daily', [AdminReportController::class, 'dailyRides'])->name('daily');
        Route::get('/monthly', [AdminReportController::class, 'monthlyRides'])->name('monthly');
        Route::get('/driver-performance', [AdminReportController::class, 'driverPerformance'])->name('driver-performance');
        Route::get('/customer-bookings', [AdminReportController::class, 'customerBookings'])->name('customer-bookings');
        Route::get('/export-daily', [AdminReportController::class, 'exportDaily'])->name('export-daily');
    });

    // Users
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [AdminUserController::class, 'index'])->name('index');
        Route::post('/{user}/update-status', [AdminUserController::class, 'updateStatus'])->name('update-status');
    });

    // Activity Logs
    Route::get('/activity-logs', [AdminUserController::class, 'activityLogs'])->name('activity-logs');
});

// Driver Routes
Route::middleware(['auth', 'verified', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverDashboardController::class, 'index'])->name('dashboard');
    Route::post('/update-availability', [DriverDashboardController::class, 'updateAvailability'])->name('update-availability');

    Route::prefix('rides')->name('rides.')->group(function () {
        Route::get('/', [DriverRideController::class, 'index'])->name('index');
        Route::get('/history', [DriverRideController::class, 'history'])->name('history');
        Route::get('/{ride}', [DriverRideController::class, 'show'])->name('show');
        Route::post('/{ride}/accept', [DriverRideController::class, 'accept'])->name('accept');
        Route::post('/{ride}/reject', [DriverRideController::class, 'reject'])->name('reject');
        Route::post('/{ride}/start', [DriverRideController::class, 'startRide'])->name('start');
        Route::post('/{ride}/complete', [DriverRideController::class, 'completeRide'])->name('complete');
    });
});

// Customer Routes
Route::middleware(['auth', 'verified', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('rides')->name('rides.')->group(function () {
        Route::get('/create', [CustomerRideController::class, 'create'])->name('create');
        Route::post('/', [CustomerRideController::class, 'store'])->name('store');
        Route::get('/history', [CustomerRideController::class, 'history'])->name('history');
        Route::get('/{ride}', [CustomerRideController::class, 'show'])->name('show');
        Route::get('/{ride}/track', [CustomerRideController::class, 'track'])->name('track');
        Route::post('/{ride}/cancel', [CustomerRideController::class, 'cancel'])->name('cancel');
        Route::post('/{ride}/rate', [CustomerRideController::class, 'rate'])->name('rate');
    });
});

require __DIR__.'/auth.php';
