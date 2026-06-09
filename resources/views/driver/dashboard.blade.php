<x-app-layout>
    <x-slot name="title">Driver Dashboard</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Driver Dashboard') }}</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">Manage your rides and earnings</p>
            </div>
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2 glass-card dark:glass-card-dark px-3 py-1.5 rounded-xl">
                    <span class="text-sm text-gray-600 dark:text-gray-400 font-medium">Status:</span>
                    <form action="{{ route('driver.update-availability') }}" method="POST" class="inline">
                        @csrf
                        <select name="status" onchange="this.form.submit()" class="text-sm rounded-lg border-0 bg-transparent dark:bg-transparent text-gray-700 dark:text-gray-300 font-medium focus:ring-0 cursor-pointer">
                            <option value="available" {{ $driver->availability_status === 'available' ? 'selected' : '' }}>🟢 Available</option>
                            <option value="busy" {{ $driver->availability_status === 'busy' ? 'selected' : '' }}>🟡 Busy</option>
                            <option value="offline" {{ $driver->availability_status === 'offline' ? 'selected' : '' }}>🔴 Offline</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Welcome Banner -->
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary-500 via-primary-600 to-secondary-600 p-6">
            <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\"40\" height=\"40\" viewBox=\"0 0 40 40\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cg fill=\"%23fff\" fill-opacity=\"0.3\" fill-rule=\"evenodd\"%3E%3Cpath d=\"M0 40L40 0H20L0 20M40 40V20L20 40\"/%3E%3C/g%3E%3C/svg%3E'); background-size: 30px 30px;"></div>
            <div class="relative flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-2xl bg-white/20 backdrop-blur-sm flex items-center justify-center text-white text-2xl font-bold shadow-lg">
                        {{ substr($driver->full_name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ explode(' ', $driver->full_name)[0] }}! 🚗</h3>
                        <p class="text-blue-100 text-sm mt-0.5">{{ $driver->vehicle_type }} · {{ $driver->vehicle_plate }} · ⭐ {{ number_format($driver->rating, 1) }}</p>
                    </div>
                </div>
                <div class="hidden sm:flex items-center space-x-2 text-white/80 text-sm bg-white/10 backdrop-blur-sm px-3 py-1.5 rounded-xl">
                    <span class="inline-flex items-center">
                        <span class="w-2 h-2 rounded-full bg-green-400 mr-1.5 animate-pulse"></span>
                        {{ ucfirst($driver->availability_status) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Pending</p>
                    <div class="w-8 h-8 rounded-lg bg-yellow-100/50 dark:bg-yellow-900/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400 group-hover:scale-105 transition-transform origin-left">{{ $pendingRides }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">awaiting response</p>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active</p>
                    <div class="w-8 h-8 rounded-lg bg-blue-100/50 dark:bg-blue-900/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-blue-600 dark:text-blue-400 group-hover:scale-105 transition-transform origin-left">{{ $assignedRides }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">in progress</p>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Completed</p>
                    <div class="w-8 h-8 rounded-lg bg-green-100/50 dark:bg-green-900/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-3xl font-bold text-green-600 dark:text-green-400 group-hover:scale-105 transition-transform origin-left">{{ $completedTrips }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">total trips</p>
            </div>

            <div class="glass-card dark:glass-card-dark rounded-xl p-5 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group">
                <div class="flex items-center justify-between mb-2">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Today's Earnings</p>
                    <div class="w-8 h-8 rounded-lg bg-purple-100/50 dark:bg-purple-900/20 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <p class="text-2xl font-bold text-purple-600 dark:text-purple-400 group-hover:scale-105 transition-transform origin-left">RWF {{ number_format($todayEarnings, 0) }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                    @if($totalEarnings > 0) RWF {{ number_format($totalEarnings, 0) }} total @endif
                </p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- New Ride Requests -->
            <div class="glass-card dark:glass-card-dark rounded-xl overflow-hidden">
                <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                    <div class="flex items-center space-x-2">
                        <div class="relative">
                            <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-yellow-500/20 to-orange-500/20 flex items-center justify-center">
                                <svg class="w-4 h-4 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            @if($newRideRequests->count() > 0)
                            <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full flex items-center justify-center text-white text-[10px] font-bold">{{ $newRideRequests->count() }}</span>
                            @endif
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">New Ride Requests</h3>
                    </div>
                </div>
                <div class="p-5">
                    @if($newRideRequests->count() > 0)
                    <div class="space-y-3">
                        @foreach($newRideRequests as $ride)
                        <div class="p-4 rounded-xl bg-gradient-to-r from-yellow-50/50 to-orange-50/50 dark:from-yellow-900/10 dark:to-orange-900/10 border border-yellow-200/50 dark:border-yellow-800/30 hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 animate-pulse">NEW</span>
                                        <span class="text-sm font-bold text-gray-900 dark:text-white font-mono">{{ $ride->ride_code }}</span>
                                    </div>
                                    <div class="mt-2 space-y-1">
                                        <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center">
                                            <span class="w-5 h-5 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mr-2 flex-shrink-0">
                                                <svg class="w-3 h-3 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>
                                            </span>
                                            {{ $ride->pickup_location }}
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 flex items-center">
                                            <span class="w-5 h-5 rounded-full bg-red-100 dark:bg-red-900/30 flex items-center justify-center mr-2 flex-shrink-0">
                                                <svg class="w-3 h-3 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>
                                            </span>
                                            {{ $ride->destination }}
                                        </p>
                                    </div>
                                    <div class="mt-2 flex items-center space-x-3 text-xs text-gray-500 dark:text-gray-400">
                                        <span>👤 {{ $ride->customer?->full_name ?? 'N/A' }}</span>
                                        <span>📏 {{ $ride->distance_km ?? '?' }} km</span>
                                    </div>
                                </div>
                                <div class="text-right ml-4">
                                    <p class="text-lg font-bold text-gray-900 dark:text-white">RWF {{ number_format($ride->estimated_fare, 0) }}</p>
                                    <a href="{{ route('driver.rides.show', $ride) }}" class="mt-2 inline-flex items-center px-3 py-1.5 bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-xs font-medium rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all shadow-sm">
                                        View Details →
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 font-medium">No new requests</p>
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">You'll be notified when a ride is assigned</p>
                        @if($driver->availability_status === 'available')
                        <div class="mt-4 inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-1.5 animate-pulse"></span>
                            Ready to accept rides
                        </div>
                        @endif
                    </div>
                    @endif
                </div>
            </div>

            <!-- Today's Rides & Activity -->
            <div class="space-y-6">
                <!-- Today's Rides -->
                <div class="glass-card dark:glass-card-dark rounded-xl overflow-hidden">
                    <div class="p-5 border-b border-gray-200/50 dark:border-white/5">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white">Today's Rides</h3>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400 bg-gray-100/50 dark:bg-white/5 px-2 py-1 rounded-lg">{{ $todayRides->count() }} rides</span>
                        </div>
                    </div>
                    <div class="p-5">
                        @if($todayRides->count() > 0)
                        <div class="space-y-2">
                            @foreach($todayRides as $ride)
                            <a href="{{ route('driver.rides.show', $ride) }}" class="flex items-center justify-between p-3 rounded-xl bg-gray-50/50 dark:bg-white/5 hover:bg-gray-100/50 dark:hover:bg-white/10 transition-all group">
                                <div class="flex items-center space-x-3">
                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-xs font-bold
                                        @if($ride->ride_status === 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                        @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                        @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                        @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                        {{ substr($ride->ride_code, -3) }}
                                    </span>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ Str::limit($ride->pickup_location, 18) }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">→ {{ Str::limit($ride->destination, 18) }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold
                                        @if($ride->ride_status === 'completed') bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400
                                        @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400
                                        @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-400
                                        @else bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 @endif">
                                        {{ $ride->statusLabel() }}
                                    </span>
                                    <svg class="w-4 h-4 text-gray-300 dark:text-gray-600 group-hover:text-primary-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </a>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-8">
                            <svg class="w-12 h-12 mx-auto mb-3 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm text-gray-500 dark:text-gray-400">No rides today</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('driver.rides.history') }}" class="glass-card dark:glass-card-dark rounded-xl p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-900 dark:text-white">Ride History</p>
                    </a>
                    <a href="{{ route('driver.rides.index') }}" class="glass-card dark:glass-card-dark rounded-xl p-4 text-center hover:shadow-md hover:-translate-y-0.5 transition-all group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/20 to-secondary-500/20 flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                            <svg class="w-5 h-5 text-primary-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-900 dark:text-white">All Rides</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Notifications -->
        @if($notifications->count() > 0)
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
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
