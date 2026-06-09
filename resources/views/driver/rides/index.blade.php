<x-app-layout>
    <x-slot name="title">My Rides</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('My Rides') }}</h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-900/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Fare</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rides as $ride)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                    <td class="px-6 py-4 text-sm font-mono font-medium">{{ $ride->ride_code }}</td>
                    <td class="px-6 py-4 text-sm">{{ $ride->customer?->full_name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm max-w-[200px] truncate">{{ $ride->pickup_location }} → {{ $ride->destination }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $ride->created_at->format('M d, H:i') }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                            @elseif($ride->ride_status === 'in_progress') bg-blue-100 text-blue-800
                            @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                            @else bg-yellow-100 text-yellow-800 @endif">{{ $ride->statusLabel() }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-right">RWF {{ number_format($ride->actual_fare ?? $ride->estimated_fare ?? 0, 0) }}</td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('driver.rides.show', $ride) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No rides assigned.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($rides->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">{{ $rides->links() }}</div>
        @endif
    </div>
</x-app-layout>
