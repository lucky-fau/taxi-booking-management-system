<x-app-layout>
    <x-slot name="title">Book a Ride</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Book a Ride') }}</h2>
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <form action="{{ route('customer.rides.store') }}" method="POST" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6 space-y-6">
            @csrf

            <div class="bg-gradient-to-r from-blue-500 to-cyan-500 rounded-lg p-4 text-white">
                <div class="flex items-center space-x-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <div>
                        <p class="font-semibold">Book Your Ride</p>
                        <p class="text-sm text-blue-100">Enter your trip details below</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="md:col-span-2">
                    <x-input-label for="pickup_location" value="Pickup Location *" />
                    <x-text-input id="pickup_location" name="pickup_location" type="text" class="mt-1 block w-full" :value="old('pickup_location')" placeholder="Enter pickup address or location" required />
                    <x-input-error :messages="$errors->get('pickup_location')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="destination" value="Destination *" />
                    <x-text-input id="destination" name="destination" type="text" class="mt-1 block w-full" :value="old('destination')" placeholder="Enter destination address or location" required />
                    <x-input-error :messages="$errors->get('destination')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="distance_km" value="Approximate Distance (km)" />
                    <x-text-input id="distance_km" name="distance_km" type="number" step="0.1" min="0" class="mt-1 block w-full" :value="old('distance_km')" placeholder="e.g., 5" />
                    <p class="text-xs text-gray-500 mt-1">Estimated fare will be calculated based on distance: RWF 1,500 base + RWF 500/km</p>
                    <x-input-error :messages="$errors->get('distance_km')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="ride_date" value="Ride Date *" />
                    <input type="date" id="ride_date" name="ride_date" value="{{ old('ride_date', date('Y-m-d')) }}" min="{{ date('Y-m-d') }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required />
                    <x-input-error :messages="$errors->get('ride_date')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="ride_time" value="Ride Time *" />
                    <input type="time" id="ride_time" name="ride_time" value="{{ old('ride_time', date('H:i')) }}" class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required />
                    <x-input-error :messages="$errors->get('ride_time')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400 font-medium">Price Estimate</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Base fare: RWF 1,500 + RWF 500 per km</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="{{ route('customer.dashboard') }}" class="px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">Cancel</a>
                <button type="submit" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all shadow-sm font-medium">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    Book Now
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
