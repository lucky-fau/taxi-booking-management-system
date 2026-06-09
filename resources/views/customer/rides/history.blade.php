<x-app-layout>
    <x-slot name="title">My Rides</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('My Rides') }}</h2>
    </x-slot>

    <div class="space-y-4">
        @forelse($rides as $ride)
        <a href="{{ route('customer.rides.show', $ride) }}" class="block bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 hover:shadow-md hover:border-blue-200 dark:hover:border-blue-700 transition-all">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3">
                        <span class="font-mono font-bold text-sm text-gray-900 dark:text-white">{{ $ride->ride_code }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                            @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-800
                            @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">
                            {{ $ride->statusLabel() }}
                        </span>
                    </div>
                    <div class="mt-2 space-y-1">
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <span class="text-green-600 font-medium">📍</span> {{ $ride->pickup_location }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <span class="text-red-600 font-medium">🏁</span> {{ $ride->destination }}
                        </p>
                    </div>
                    @if($ride->driver)
                    <p class="text-xs text-gray-500 mt-2">🚗 {{ $ride->driver->full_name }} • {{ $ride->driver->vehicle_plate }}</p>
                    @endif
                </div>
                <div class="text-right ml-4">
                    <p class="text-sm font-bold text-gray-900 dark:text-white">RWF {{ number_format($ride->actual_fare ?? $ride->estimated_fare ?? 0, 0) }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $ride->created_at->format('M d, H:i') }}</p>
                    <svg class="w-4 h-4 text-gray-400 mt-2 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </div>
            </div>
        </a>
        @empty
        <div class="text-center py-12 text-gray-500 dark:text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-lg font-medium">No rides yet</p>
            <p class="text-sm mt-1">Book your first ride to get started!</p>
            <a href="{{ route('customer.rides.create') }}" class="inline-flex items-center mt-4 px-4 py-2 bg-gradient-to-r from-blue-600 to-cyan-500 text-white rounded-lg hover:from-blue-700 hover:to-cyan-600 transition-all">
                Book a Ride
            </a>
        </div>
        @endforelse

        @if($rides->hasPages())
        <div class="mt-4">{{ $rides->links() }}</div>
        @endif
    </div>
</x-app-layout>
