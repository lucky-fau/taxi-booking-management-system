<x-app-layout>
    <x-slot name="title">Daily Rides Report</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Daily Rides Report') }}</h2>
            <a href="{{ route('admin.reports.export-daily', ['date' => $date]) }}" class="px-4 py-2 bg-green-500 text-white text-sm rounded-lg hover:bg-green-600 transition-colors">
                <svg class="w-4 h-4 inline mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV
            </a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Date Filter -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <form method="GET" class="flex items-center space-x-4">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Select Date:</label>
                <input type="date" name="date" value="{{ $date }}" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">View</button>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $summary['total'] }}</p>
                <p class="text-xs text-gray-500">Total Rides</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-green-600">{{ $summary['completed'] }}</p>
                <p class="text-xs text-gray-500">Completed</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-red-600">{{ $summary['cancelled'] }}</p>
                <p class="text-xs text-gray-500">Cancelled</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-yellow-600">{{ $summary['pending'] }}</p>
                <p class="text-xs text-gray-500">Pending</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-purple-600">RWF {{ number_format($summary['revenue'], 0) }}</p>
                <p class="text-xs text-gray-500">Revenue</p>
            </div>
        </div>

        <!-- Rides Table -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Rides on {{ \Carbon\Carbon::parse($date)->format('F d, Y') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-900/50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Driver</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Fare</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($rides as $ride)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-mono">{{ $ride->ride_code }}</td>
                            <td class="px-4 py-3 text-sm">{{ $ride->customer?->full_name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm">{{ $ride->driver?->full_name ?? 'N/A' }}</td>
                            <td class="px-4 py-3 text-sm max-w-[200px] truncate">{{ $ride->pickup_location }} → {{ $ride->destination }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-medium
                                @if($ride->ride_status === 'completed') bg-green-100 text-green-800
                                @elseif($ride->ride_status === 'cancelled') bg-red-100 text-red-800
                                @else bg-yellow-100 text-yellow-800 @endif">{{ $ride->statusLabel() }}</span></td>
                            <td class="px-4 py-3 text-sm text-right">RWF {{ number_format($ride->actual_fare ?? $ride->estimated_fare ?? 0, 0) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
