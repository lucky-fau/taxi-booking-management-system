<x-app-layout>
    <x-slot name="title">Driver Details</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Driver Details') }} - {{ $driver->full_name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.drivers.edit', $driver) }}" class="inline-flex items-center px-3 py-2 bg-cyan-500 text-white text-sm rounded-lg hover:bg-cyan-600 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <a href="{{ route('admin.drivers.index') }}" class="inline-flex items-center px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Back</a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Driver Info -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white text-3xl font-bold mx-auto">
                        {{ substr($driver->full_name, 0, 1) }}
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">{{ $driver->full_name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Driver Code: {{ $driver->driver_code }}</p>
                    <div class="mt-3 flex justify-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($driver->availability_status === 'available') bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400
                            @elseif($driver->availability_status === 'busy') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400
                            @else bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-400 @endif">
                            {{ ucfirst($driver->availability_status) }}
                        </span>
                        @if($driver->is_verified)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400">Verified</span>
                        @endif
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Phone</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->phone }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Email</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->user->email }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">License</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->license_number }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Vehicle</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->vehicle_type }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Plate</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->vehicle_plate }}</span>
                    </div>
                    @if($driver->vehicle_color)
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Color</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->vehicle_color }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Rating</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ number_format($driver->rating, 1) }} ⭐</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Total Rides</span>
                        <span class="text-gray-900 dark:text-white font-medium">{{ $driver->total_rides }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Earnings</span>
                        <span class="text-gray-900 dark:text-white font-medium">RWF {{ number_format($driver->total_earnings, 0) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Rides -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Recent Rides</h3>
                </div>
                <div class="p-6">
                    @if($driver->rides->count() > 0)
                    <div class="space-y-2">
                        @foreach($driver->rides as $ride)
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->ride_code }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $ride->pickup_location }} → {{ $ride->destination }}</p>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                    @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                                    @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                                    @else bg-yellow-100 text-yellow-800 @endif">
                                    {{ $ride->statusLabel() }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">{{ $ride->created_at->format('M d, H:i') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <p class="text-center text-gray-500 dark:text-gray-400 py-4">No rides assigned yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
