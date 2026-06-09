<x-app-layout>
    <x-slot name="title">Customer Dashboard</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('My Dashboard') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Book rides and track your journey</p>
            </div>
            <a href="{{ route('customer.rides.create') }}" class="btn-primary inline-flex items-center px-5 py-2.5 text-sm font-medium rounded-xl shadow-sm">
                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                Book a Ride
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-500 via-primary-600 to-secondary-600 p-6 sm:p-8">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\" fill-rule=\"evenodd\"%3E%3Cpath d=\"M0 40L40 0H20L0 20M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
            <div class="relative">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        {{ substr($customer->full_name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Welcome back, {{ explode(' ', $customer->full_name)[0] }}! 🎉</h3>
                        <p class="text-blue-100 text-sm mt-0.5">{{ $customer->city }}, Rwanda</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Total Rides</p>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500/10 to-secondary-500/10 dark:from-primary-500/20 dark:to-secondary-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-gray-900 dark:text-white group-hover:text-primary-500 dark:group-hover:text-secondary-400 transition-colors">{{ $totalRides }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">lifetime rides</p>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Completed</p>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-green-500/10 to-emerald-500/10 dark:from-green-500/20 dark:to-emerald-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600 dark:text-green-400 group-hover:scale-105 transition-transform origin-left">{{ $completedRides }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">successful trips</p>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active</p>
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-500/10 to-cyan-500/10 dark:from-blue-500/20 dark:to-cyan-500/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 group-hover:scale-105 transition-transform origin-left">{{ $activeRides }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">in progress</p>
            </div>
        </div>

        <!-- Active Ride Banner -->
        @if($activeRide)
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-500 to-green-600 p-6 shadow-xl">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\"%3E%3Cpath d=\"M0 38L38 0H20L0 18M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
            <div class="relative">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-white/20 text-white">
                                <span class="w-1.5 h-1.5 bg-green-300 rounded-full mr-1.5 animate-pulse"></span>
                                @if($activeRide->ride_status === 'in_progress') In Progress @else Accepted @endif
                            </span>
                            <span class="text-white/60 text-sm font-mono">{{ $activeRide->ride_code }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-white">Your ride is {{ $activeRide->ride_status === 'in_progress' ? 'on the way!' : 'confirmed!' }}</h3>
                        <div class="mt-4 space-y-2">
                            <p class="text-white/90 flex items-center">
                                <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center mr-2">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>
                                </span>
                                {{ $activeRide->pickup_location }}
                            </p>
                            <p class="text-white/90 flex items-center">
                                <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center mr-2">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20"><rect x="2" y="2" width="16" height="16" rx="3"/></svg>
                                </span>
                                {{ $activeRide->destination }}
                            </p>
                            @if($activeRide->driver)
                            <div class="mt-3 pt-3 border-t border-white/20">
                                <p class="text-white/80 text-sm">🚗 Driver: <strong>{{ $activeRide->driver->full_name }}</strong> · {{ $activeRide->driver->vehicle_plate }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="hidden sm:flex flex-col items-center">
                        <div class="w-20 h-20 rounded-full bg-white/20 backdrop-blur-sm flex items-center justify-center mb-2">
                            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10m10 0h4m-4 0H9m4 0V7a1 1 0 011-1h3a1 1 0 011 1v9"/>
                            </svg>
                        </div>
                        <a href="{{ route('customer.rides.show', $activeRide) }}" class="btn-primary px-4 py-2 text-sm font-medium rounded-xl shadow-sm inline-flex items-center">
                            Track Ride
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
                <div class="mt-4 sm:hidden">
                    <a href="{{ route('customer.rides.show', $activeRide) }}" class="btn-primary w-full px-4 py-2.5 text-sm font-medium rounded-xl inline-flex items-center justify-center">
                        Track Ride
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- Quick Book CTA -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-500 to-secondary-600 p-6 shadow-xl">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"60\" height=\"60\" viewBox=\"0 0 60 60\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\"%3E%3Cpath d=\"M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4z\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 40px 40px;"></div>
            <div class="relative flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-white">Need a ride? 🚗</h3>
                    <p class="text-blue-100 text-sm mt-1">Book a taxi in seconds and track it in real-time</p>
                </div>
                <a href="{{ route('customer.rides.create') }}" class="btn-primary px-6 py-3 text-sm font-semibold rounded-xl shadow-sm inline-flex items-center bg-white text-primary-600 hover:bg-gray-100">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Book Now
                </a>
            </div>
        </div>
        @endif

        <!-- Recent Rides & Notifications -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Rides -->
            <div class="glass-card dark:glass-card-dark rounded-xl overflow-hidden">
                <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-primary-500/20 to-secondary-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Recent Rides</h3>
                        </div>
                        <a href="{{ route('customer.rides.history') }}" class="text-xs font-medium text-primary-500 hover:text-primary-600 dark:text-secondary-400 transition-colors">View All →</a>
                    </div>
                </div>
                <div class="p-5">
                    @if($recentRides->count() > 0)
                    <div class="space-y-2">
                        @foreach($recentRides as $ride)
                        <a href="{{ route('customer.rides.show', $ride) }}" class="flex items-center justify-between p-3 rounded-xl bg-gray-50/50 dark:bg-white/5 hover:bg-gray-100/50 dark:hover:bg-white/10 transition-all group">
                            <div class="flex items-center space-x-3">
                                <span class="inline-flex items-center justify-center w-10 h-10 rounded-xl text-sm font-bold
                                    @if($ride->ride_status === 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                    @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                    @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                    @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif
                                    group-hover:scale-110 transition-transform">
                                    {{ substr($ride->ride_code, -3) }}
                                </span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ Str::limit($ride->pickup_location, 15) }} → {{ Str::limit($ride->destination, 15) }}</p>
                                    @if($ride->driver)
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $ride->driver->full_name }}</p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold
                                    @if($ride->ride_status === 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                    @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                    @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                    @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                    {{ $ride->statusLabel() }}
                                </span>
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
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">Book your first ride to get started!</p>
                        <a href="{{ route('customer.rides.create') }}" class="mt-4 inline-flex items-center btn-primary px-4 py-2 text-sm font-medium rounded-xl">
                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Book a Ride
                        </a>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Notifications -->
            <div class="glass-card dark:glass-card-dark rounded-xl overflow-hidden">
                <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-rose-500/20 to-pink-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900 dark:text-white">Notifications</h3>
                        </div>
                        @if($unreadCount > 0)
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400">{{ $unreadCount }} unread</span>
                        @endif
                    </div>
                </div>
                <div class="p-5">
                    @if($notifications->count() > 0)
                    <div class="space-y-1">
                        @foreach($notifications as $notif)
                        <div class="flex items-start space-x-3 p-3 rounded-xl hover:bg-gray-50/50 dark:hover:bg-white/5 transition-colors">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-2.5 h-2.5 rounded-full {{ $notif->is_read ? 'bg-gray-300 dark:bg-gray-600' : 'bg-primary-500' }}"></div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $notif->title }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">{{ $notif->message }}</p>
                                <p class="text-xs text-gray-400 dark:text-gray-600 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <p class="text-sm text-gray-500 dark:text-gray-400">No notifications yet</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
