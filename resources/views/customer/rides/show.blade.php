<x-app-layout>
    <x-slot name="title">Ride Details</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Ride Details') }} - {{ $ride->ride_code }}</h2>
            <a href="{{ route('customer.rides.history') }}" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-lg">Back</a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Ride Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Trip Information</h3>
                    <span class="px-3 py-1 rounded-full text-sm font-medium
                        @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                        @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-800
                        @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                        @else bg-yellow-100 text-yellow-800 @endif">
                        {{ $ride->statusLabel() }}
                    </span>
                </div>
                <div class="space-y-3">
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Pickup</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->pickup_location }}</p>
                        </div>
                    </div>
                    <div class="border-l-2 border-dashed border-gray-300 dark:border-gray-600 ml-4 h-4"></div>
                    <div class="flex items-start space-x-3">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20"><circle cx="10" cy="10" r="8"/></svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Destination</p>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->destination }}</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-gray-200">
                    <div>
                        <p class="text-xs text-gray-500">Date</p>
                        <p class="text-sm font-medium">{{ $ride->ride_date->format('M d, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Time</p>
                        <p class="text-sm font-medium">{{ $ride->ride_time }}</p>
                    </div>
                    @if($ride->distance_km)
                    <div>
                        <p class="text-xs text-gray-500">Distance</p>
                        <p class="text-sm font-medium">{{ $ride->distance_km }} km</p>
                    </div>
                    @endif
                    <div>
                        <p class="text-xs text-gray-500">Fare</p>
                        <p class="text-sm font-bold {{ $ride->ride_status === 'completed' ? 'text-green-600' : 'text-gray-900 dark:text-white' }}">
                            RWF {{ number_format($ride->actual_fare ?? $ride->estimated_fare ?? 0, 0) }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Driver Info -->
            @if($ride->driver)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Your Driver</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-500 to-cyan-500 flex items-center justify-center text-white text-2xl font-bold">
                        {{ substr($ride->driver->full_name, 0, 1) }}
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $ride->driver->full_name }}</p>
                        <p class="text-sm text-gray-500">{{ $ride->driver->vehicle_type }} • {{ $ride->driver->vehicle_plate }}</p>
                        <div class="flex items-center mt-1">
                            <span class="text-sm font-medium">{{ number_format($ride->driver->rating, 1) }}</span>
                            <svg class="w-4 h-4 ml-1 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                            <span class="text-xs text-gray-400 ml-1">({{ $ride->driver->total_rides }} rides)</span>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Rating -->
            @if($ride->isCompleted() && !$ride->rating)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Rate Your Ride</h3>
                <form action="{{ route('customer.rides.rate', $ride) }}" method="POST" x-data="{ rating: 0, hover: 0 }">
                    @csrf
                    <div class="flex space-x-1 mb-4">
                        @for($i = 1; $i <= 5; $i++)
                        <button type="button" @click="rating = {{ $i }}" @mouseover="hover = {{ $i }}" @mouseleave="hover = 0" class="focus:outline-none">
                            <svg class="w-10 h-10 cursor-pointer transition-colors" 
                                 :class="(hover || rating) >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300 dark:text-gray-600'" 
                                 fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </button>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" :value="rating">
                    <div>
                        <textarea name="comment" rows="2" placeholder="Share your experience (optional)..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                    </div>
                    <div class="mt-3">
                        <button type="submit" class="px-4 py-2 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg hover:from-yellow-600 hover:to-orange-600 transition-all font-medium">
                            Submit Rating
                        </button>
                    </div>
                </form>
            </div>
            @endif

            @if($ride->rating)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Your Rating</h3>
                <div class="flex items-center space-x-2">
                    <span class="text-2xl font-bold">{{ $ride->rating->rating }}</span>
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= $ride->rating->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                    </div>
                </div>
                @if($ride->rating->comment)
                <p class="mt-2 text-sm text-gray-600">{{ $ride->rating->comment }}</p>
                @endif
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="space-y-4">
            @if(in_array($ride->ride_status, ['pending', 'accepted']))
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-red-200 dark:border-red-800 p-6">
                <h3 class="text-lg font-semibold text-red-600 mb-4">Cancel Ride</h3>
                <form action="{{ route('customer.rides.cancel', $ride) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this ride?');">
                    @csrf
                    <textarea name="cancellation_reason" rows="2" placeholder="Reason for cancellation..." class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 mb-3"></textarea>
                    <button type="submit" class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors font-medium">Cancel Ride</button>
                </form>
            </div>
            @endif

            @if($ride->isInProgress() || $ride->isAccepted())
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Track Ride</h3>
                <p class="text-sm text-gray-500 mb-3">Your ride status: <strong>{{ $ride->statusLabel() }}</strong></p>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2 text-sm">
                        <div class="w-2 h-2 rounded-full {{ in_array($ride->ride_status, ['accepted', 'in_progress', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <span class="{{ in_array($ride->ride_status, ['accepted', 'in_progress', 'completed']) ? 'text-green-600 font-medium' : 'text-gray-400' }}">Driver Assigned</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm">
                        <div class="w-2 h-2 rounded-full {{ in_array($ride->ride_status, ['in_progress', 'completed']) ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <span class="{{ in_array($ride->ride_status, ['in_progress', 'completed']) ? 'text-green-600 font-medium' : 'text-gray-400' }}">Ride In Progress</span>
                    </div>
                    <div class="flex items-center space-x-2 text-sm">
                        <div class="w-2 h-2 rounded-full {{ $ride->ride_status === 'completed' ? 'bg-green-500' : 'bg-gray-300' }}"></div>
                        <span class="{{ $ride->ride_status === 'completed' ? 'text-green-600 font-medium' : 'text-gray-400' }}">Ride Completed</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
