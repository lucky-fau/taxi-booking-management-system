<x-app-layout>
    <x-slot name="title">Ride Details</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Ride Details') }} - {{ $ride->ride_code }}</h2>
            <a href="{{ route('admin.rides.index') }}" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-lg hover:bg-gray-200">Back</a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Ride Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Ride Information</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mt-1
                            @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                            @elseif($ride->ride_status === 'pending') bg-yellow-100 text-yellow-800
                            @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ $ride->statusLabel() }}
                        </span>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Date & Time</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $ride->ride_date->format('M d, Y') }} at {{ $ride->ride_time }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Pickup Location</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $ride->pickup_location }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Destination</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $ride->destination }}</p>
                    </div>
                    @if($ride->distance_km)
                    <div>
                        <p class="text-sm text-gray-500">Distance</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">{{ $ride->distance_km }} km</p>
                    </div>
                    @endif
                    @if($ride->estimated_fare)
                    <div>
                        <p class="text-sm text-gray-500">Estimated Fare</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white mt-1">RWF {{ number_format($ride->estimated_fare, 0) }}</p>
                    </div>
                    @endif
                    @if($ride->actual_fare)
                    <div>
                        <p class="text-sm text-gray-500">Actual Fare</p>
                        <p class="text-sm font-medium text-green-600 mt-1">RWF {{ number_format($ride->actual_fare, 0) }}</p>
                    </div>
                    @endif
                    @if($ride->cancellation_reason)
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Cancellation Reason</p>
                        <p class="text-sm font-medium text-red-600 mt-1">{{ $ride->cancellation_reason }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Rating -->
            @if($ride->rating)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Customer Rating</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $ride->rating->rating }}</span>
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $ride->rating->rating ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                </div>
                @if($ride->rating->comment)
                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ $ride->rating->comment }}</p>
                @endif
            </div>
            @endif
        </div>

        <div class="space-y-6">
            <!-- Customer Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Customer</h3>
                @if($ride->customer)
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-500 to-cyan-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($ride->customer->full_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->customer->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ $ride->customer->phone }}</p>
                    </div>
                </div>
                @else
                <p class="text-sm text-gray-500">Customer not found</p>
                @endif
            </div>

            <!-- Driver Info & Assignment -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6" x-data="driverAssign()">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Driver</h3>
                @if($ride->driver)
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white font-bold text-lg">
                        {{ substr($ride->driver->full_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->driver->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ $ride->driver->vehicle_type }} • {{ $ride->driver->vehicle_plate }}</p>
                    </div>
                </div>
                @elseif($ride->isPending())
                <div>
                    <form action="{{ route('admin.rides.assign-driver', $ride) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assign a Driver</label>
                            <select name="driver_id" x-model="selectedDriver" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="">Loading available drivers...</option>
                                <template x-for="driver in drivers" :key="driver.id">
                                    <option :value="driver.id" x-text="driver.full_name + ' (' + driver.vehicle_type + ' - ' + driver.vehicle_plate + ') ⭐' + driver.rating"></option>
                                </template>
                            </select>
                            <p x-show="drivers.length === 0 && !loading" class="text-xs text-red-500 mt-1">No available drivers found.</p>
                        </div>
                        <button type="submit" :disabled="!selectedDriver" class="w-full px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white text-sm rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all disabled:opacity-50 disabled:cursor-not-allowed">
                            Assign Driver
                        </button>
                    </form>
                </div>
                @else
                <p class="text-sm text-gray-500">No driver assigned</p>
                @endif

                <script>
                    function driverAssign() {
                        return {
                            drivers: [],
                            selectedDriver: '',
                            loading: true,
                            init() {
                                fetch('{{ route("admin.rides.available-drivers") }}')
                                    .then(res => res.json())
                                    .then(data => {
                                        this.drivers = data;
                                        this.loading = false;
                                    })
                                    .catch(() => {
                                        this.loading = false;
                                    });
                            }
                        }
                    }
                </script>
            </div>

            <!-- Cancel Ride -->
            @if(in_array($ride->ride_status, ['pending', 'accepted']))
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-red-200 dark:border-red-800 p-6">
                <h3 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-4">Cancel Ride</h3>
                <form action="{{ route('admin.rides.cancel', $ride) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this ride?');">
                    @csrf
                    <div class="space-y-3">
                        <textarea name="cancellation_reason" rows="2" placeholder="Reason for cancellation..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500" required></textarea>
                        <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white text-sm rounded-lg hover:bg-red-600 transition-colors">Cancel Ride</button>
                    </div>
                </form>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
