<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Admin Dashboard') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Overview of your taxi booking platform</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center px-4 py-2 btn-primary text-sm font-medium rounded-xl">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    View Reports
                </a>
                <div class="text-sm text-gray-500 dark:text-gray-400 bg-white/50 dark:bg-gray-800/50 px-3 py-1.5 rounded-lg">
                    {{ now()->format('l, F j, Y') }}
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="title">Admin Dashboard</x-slot>

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-500 via-primary-600 to-secondary-600 p-6 sm:p-8">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\" fill-rule=\"evenodd\"%3E%3Cpath d=\"M0 40L40 0H20L0 20M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-white">Welcome back, {{ auth()->user()->name }}! 👋</h3>
                    <p class="text-blue-100 mt-1">Here's what's happening with your taxi platform today.</p>
                </div>
                <div class="hidden sm:flex items-center space-x-2 text-white/80 text-sm">
                    <span class="pulse-dot inline-block"></span>
                    <span>System Active</span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="glass-card dark:glass-card-dark rounded-xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Drivers</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 group-hover:text-primary-500 dark:group-hover:text-secondary-400 transition-colors">{{ $totalDrivers }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-primary-500/10 to-primary-600/10 dark:from-primary-500/20 dark:to-primary-600/20 p-3.5 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-sm">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1.5"></span>
                        {{ $activeDrivers }} active now
                    </span>
                </div>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Customers</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 group-hover:text-green-500 transition-colors">{{ $totalCustomers }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-500/10 to-emerald-600/10 dark:from-green-500/20 dark:to-emerald-600/20 p-3.5 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Total registered users</span>
                </div>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Rides</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 group-hover:text-secondary-500 transition-colors">{{ $totalRides }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-secondary-500/10 to-cyan-600/10 dark:from-secondary-500/20 dark:to-cyan-600/20 p-3.5 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-sm space-x-3">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400">{{ $pendingRides }} pending</span>
                    <span class="text-gray-300 dark:text-gray-600">|</span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">{{ $completedRides }} done</span>
                </div>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-6 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Revenue</p>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1 group-hover:text-purple-500 transition-colors">RWF {{ number_format($revenue, 0) }}</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-500/10 to-fuchsia-600/10 dark:from-purple-500/20 dark:to-fuchsia-600/20 p-3.5 rounded-xl group-hover:scale-110 transition-transform">
                        <svg class="w-8 h-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="mt-3 flex items-center text-sm">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">RWF {{ number_format($todayRevenue, 0) }} today</span>
                </div>
            </div>
        </div>

        <!-- Quick Actions Row -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('admin.drivers.create') }}" class="glass-card dark:glass-card-dark rounded-xl p-4 flex items-center space-x-3 hover:shadow-md hover:-translate-y-0.5 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary-500/20 to-secondary-500/20 dark:from-primary-500/30 dark:to-secondary-500/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Add New Driver</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Register a new driver account</p>
                </div>
            </a>
            <a href="{{ route('admin.customers.create') }}" class="glass-card dark:glass-card-dark rounded-xl p-4 flex items-center space-x-3 hover:shadow-md hover:-translate-y-0.5 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 dark:from-green-500/30 dark:to-emerald-500/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">Add New Customer</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Create a customer account</p>
                </div>
            </a>
            <a href="{{ route('admin.rides.index') }}" class="glass-card dark:glass-card-dark rounded-xl p-4 flex items-center space-x-3 hover:shadow-md hover:-translate-y-0.5 transition-all group">
                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-secondary-500/20 to-cyan-500/20 dark:from-secondary-500/30 dark:to-cyan-500/30 flex items-center justify-center group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6 text-secondary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-900 dark:text-white">View All Rides</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Manage and track all rides</p>
                </div>
            </a>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Recent Rides -->
            <div class="lg:col-span-2 glass-card dark:glass-card-dark rounded-xl overflow-hidden">
                <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500/20 to-secondary-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Rides</h3>
                        </div>
                        <a href="{{ route('admin.rides.index') }}" class="text-sm font-medium text-primary-500 hover:text-primary-600 dark:text-secondary-400 dark:hover:text-secondary-300 transition-colors">View All →</a>
                    </div>
                </div>
                <div class="p-5">
                    @if($recentRides->count() > 0)
                    <div class="space-y-2">
                        @foreach($recentRides as $ride)
                        <a href="{{ route('admin.rides.show', $ride) }}" class="flex items-center justify-between p-3 rounded-xl bg-gray-50/50 dark:bg-white/5 hover:bg-gray-100/50 dark:hover:bg-white/10 transition-all group">
                            <div class="flex items-center space-x-3">
                                <div class="flex-shrink-0">
                                    <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-bold
                                        @if($ride->ride_status === 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                        @elseif($ride->ride_status === 'pending') bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400
                                        @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                        @else bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400 @endif
                                        group-hover:scale-110 transition-transform">
                                        {{ substr($ride->ride_code, -4) }}
                                    </span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $ride->ride_code }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                        <span class="text-gray-400">📍</span> {{ Str::limit($ride->pickup_location, 18) }}
                                        <span class="text-gray-300 dark:text-gray-600 mx-1">→</span>
                                        <span class="text-gray-400">🏁</span> {{ Str::limit($ride->destination, 18) }}
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                                        {{ $ride->customer?->full_name ?? 'N/A' }}
                                        @if($ride->driver) · {{ $ride->driver->full_name }} @endif
                                    </p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                    @if($ride->actual_fare)RWF {{ number_format($ride->actual_fare, 0) }}
                                    @elseif($ride->estimated_fare)RWF {{ number_format($ride->estimated_fare, 0) }}
                                    @else-@endif
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $ride->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">No rides yet</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Rides will appear here once customers start booking</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="space-y-6">
                <!-- Weekly Chart -->
                <div class="glass-card dark:glass-card-dark rounded-xl p-5">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Weekly Rides</h3>
                    </div>
                    @if($weeklyRides->count() > 0)
                    <div class="flex items-end space-x-1.5 h-40" x-data="{ 
                        maxTotal: {{ $weeklyRides->max('total') ?: 1 }},
                        rides: {{ json_encode($weeklyRides->map(fn($r) => ['day' => \Carbon\Carbon::parse($r->date)->format('D'), 'total' => $r->total])->values()) }}
                    }">
                        <template x-for="(day, i) in rides" :key="i">
                            <div class="flex-1 flex flex-col items-center group">
                                <span x-text="day.total" class="text-xs font-bold text-gray-700 dark:text-gray-300 mb-1.5 opacity-0 group-hover:opacity-100 transition-opacity"></span>
                                <div class="w-full rounded-lg bg-gradient-to-t from-primary-500 to-secondary-400 hover:from-primary-600 hover:to-secondary-500 transition-all cursor-pointer relative overflow-hidden"
                                     :style="{ height: (day.total / maxTotal) * 100 + '%' }">
                                    <div class="absolute inset-0 bg-white/20 dark:bg-white/10 opacity-0 hover:opacity-100 transition-opacity"></div>
                                </div>
                                <span x-text="day.day" class="text-xs text-gray-500 dark:text-gray-400 mt-1.5 font-medium"></span>
                            </div>
                        </template>
                    </div>
                    @php
                        $totalWeek = $weeklyRides->sum('total');
                    @endphp
                    <div class="mt-4 pt-3 border-t border-gray-100 dark:border-white/5">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">This week total</span>
                            <span class="font-bold text-gray-900 dark:text-white">{{ $totalWeek }} rides</span>
                        </div>
                    </div>
                    @else
                    <div class="text-center py-8">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No ride data this week</p>
                    </div>
                    @endif
                </div>

                <!-- Top Drivers -->
                <div class="glass-card dark:glass-card-dark rounded-xl p-5">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-500/20 to-orange-500/20 flex items-center justify-center">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">Top Drivers</h3>
                    </div>
                    @if($topDrivers->count() > 0)
                    <div class="space-y-3">
                        @foreach($topDrivers as $index => $driver)
                        <div class="flex items-center justify-between p-2.5 rounded-xl hover:bg-gray-50/50 dark:hover:bg-white/5 transition-colors">
                            <div class="flex items-center space-x-3">
                                <span class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold
                                    @if($index === 0) bg-gradient-to-br from-amber-400 to-amber-500 text-white shadow-sm
                                    @elseif($index === 1) bg-gradient-to-br from-gray-300 to-gray-400 text-white
                                    @elseif($index === 2) bg-gradient-to-br from-orange-400 to-orange-500 text-white
                                    @else bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400 @endif">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $driver->full_name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $driver->vehicle_type }} · {{ $driver->vehicle_plate }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $driver->total_rides }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">rides</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <p class="text-sm text-gray-500 dark:text-gray-400">No drivers registered yet</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        @if($recentNotifications->count() > 0)
        <div class="glass-card dark:glass-card-dark rounded-xl overflow-hidden">
            <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rose-500/20 to-pink-500/20 flex items-center justify-center">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Notifications</h3>
                </div>
            </div>
            <div class="p-5">
                <div class="space-y-1">
                    @foreach($recentNotifications as $notif)
                    <div class="flex items-start space-x-3 p-3 rounded-xl hover:bg-gray-50/50 dark:hover:bg-white/5 transition-colors">
                        <div class="flex-shrink-0 mt-1">
                            <div class="w-2.5 h-2.5 rounded-full {{ $notif->is_read ? 'bg-gray-300 dark:bg-gray-600' : 'bg-primary-500' }}"></div>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $notif->title }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $notif->message }}</p>
                            <p class="text-xs text-gray-400 dark:text-gray-600 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
