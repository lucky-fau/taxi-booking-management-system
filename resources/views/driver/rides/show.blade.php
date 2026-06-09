<x-app-layout>
    <x-slot name="title">Ride Details</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Ride Details') }} - {{ $ride->ride_code }}</h2>
            <a href="{{ route('driver.rides.index') }}" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-lg">Back</a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Trip Information</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <span class="px-3 py-1 rounded-full text-sm font-medium
                            @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                            @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-800
                            @elseif($ride->ride_status === 'pending') bg-yellow-100 text-yellow-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $ride->statusLabel() }}
                        </span>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Pickup</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->pickup_location }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-sm text-gray-500">Destination</p>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->destination }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Distance</p>
                        <p class="text-sm font-medium">{{ $ride->distance_km ?? 'N/A' }} km</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Estimated Fare</p>
                        <p class="text-sm font-medium">RWF {{ number_format($ride->estimated_fare, 0) }}</p>
                    </div>
                    @if($ride->actual_fare)
                    <div>
                        <p class="text-sm text-gray-500">Actual Fare</p>
                        <p class="text-lg font-bold text-green-600">RWF {{ number_format($ride->actual_fare, 0) }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Customer</h3>
                @if($ride->customer)
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 rounded-full bg-gradient-to-br from-green-500 to-cyan-500 flex items-center justify-center text-white font-bold">{{ substr($ride->customer->full_name, 0, 1) }}</div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->customer->full_name }}</p>
                        <p class="text-xs text-gray-500">{{ $ride->customer->phone }}</p>
                    </div>
                </div>
                @endif
            </div>

            @if($ride->rating)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Customer Rating</h3>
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

        <!-- Actions Panel -->
        <div class="space-y-4">
            @if($ride->isPending())
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-3">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Actions</h3>
                <form action="{{ route('driver.rides.accept', $ride) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg hover:from-green-600 hover:to-emerald-600 transition-all font-medium">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Accept Ride
                    </button>
                </form>
                <form action="{{ route('driver.rides.reject', $ride) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-all font-medium" onclick="return confirm('Reject this ride?')">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        Reject Ride
                    </button>
                </form>
            </div>
            @endif

            @if($ride->isAccepted())
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <form action="{{ route('driver.rides.start', $ride) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-lg hover:from-blue-600 hover:to-cyan-600 transition-all font-medium">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Start Ride
                    </button>
                </form>
            </div>
            @endif

            @if($ride->isInProgress())
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Complete Ride</h3>
                <form action="{{ route('driver.rides.complete', $ride) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Actual Fare (RWF)</label>
                        <input type="number" name="actual_fare" step="100" min="500" value="{{ $ride->estimated_fare }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Distance (km)</label>
                        <input type="number" name="distance_km" step="0.1" min="0" value="{{ $ride->distance_km }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                    <button type="submit" class="w-full px-4 py-3 bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-lg hover:from-green-600 hover:to-emerald-600 transition-all font-medium">
                        <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Complete Ride
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
