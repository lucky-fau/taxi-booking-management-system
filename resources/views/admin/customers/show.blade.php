<x-app-layout>
    <x-slot name="title">Customer Details</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Customer Details') }} - {{ $customer->full_name }}</h2>
            <a href="{{ route('admin.customers.index') }}" class="px-3 py-2 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 text-sm rounded-lg hover:bg-gray-200">Back</a>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="text-center">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-br from-green-500 to-cyan-500 flex items-center justify-center text-white text-3xl font-bold mx-auto">
                        {{ substr($customer->full_name, 0, 1) }}
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-gray-900 dark:text-white">{{ $customer->full_name }}</h3>
                    <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                </div>
                <div class="mt-6 space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Phone</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $customer->phone }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">City</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $customer->city }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Total Rides</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $customer->total_rides }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Joined</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $customer->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Ride History</h3>
                </div>
                <div class="p-6">
                    @if($customer->rides->count() > 0)
                    <div class="space-y-2">
                        @foreach($customer->rides as $ride)
                        <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $ride->ride_code }}</p>
                                <p class="text-xs text-gray-500">{{ $ride->pickup_location }} → {{ $ride->destination }}</p>
                                <p class="text-xs text-gray-400">{{ $ride->driver?->full_name ?? 'No driver' }}</p>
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
                    <p class="text-center text-gray-500 py-4">No rides yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
