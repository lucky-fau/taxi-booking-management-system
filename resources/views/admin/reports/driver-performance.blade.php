<x-app-layout>
    <x-slot name="title">Driver Performance</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Driver Performance Report') }}</h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vehicle</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Rides</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Completed</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Completion Rate</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Rating</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Earnings</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($drivers as $driver)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white text-sm font-semibold">{{ substr($driver->full_name, 0, 1) }}</div>
                            <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">{{ $driver->full_name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $driver->vehicle_type }} • {{ $driver->vehicle_plate }}</td>
                    <td class="px-6 py-4 text-center text-sm text-gray-900 dark:text-white">{{ $driver->total_rides }}</td>
                    <td class="px-6 py-4 text-center text-sm text-green-600 font-medium">{{ $driver->completed_rides }}</td>
                    <td class="px-6 py-4 text-center">
                        @php $rate = $driver->total_rides > 0 ? round(($driver->completed_rides / $driver->total_rides) * 100) : 0; @endphp
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $rate >= 80 ? 'bg-green-100 text-green-800' : ($rate >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $rate }}%
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center">
                            <span class="text-sm font-medium">{{ number_format($driver->rating, 1) }}</span>
                            <svg class="w-4 h-4 ml-1 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium text-gray-900 dark:text-white">RWF {{ number_format($driver->total_earnings, 0) }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No drivers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($drivers->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">{{ $drivers->links() }}</div>
        @endif
    </div>
</x-app-layout>
