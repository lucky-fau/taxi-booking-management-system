<x-app-layout>
    <x-slot name="title">Monthly Rides Report</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Monthly Rides Report') }}</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
            <form method="GET" class="flex items-center space-x-4">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Select Month:</label>
                <input type="month" name="month" value="{{ $month }}" class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">View</button>
            </form>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $summary['total'] }}</p>
                <p class="text-xs text-gray-500">Total</p>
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
                <p class="text-2xl font-bold text-purple-600">RWF {{ number_format($summary['revenue'], 0) }}</p>
                <p class="text-xs text-gray-500">Revenue</p>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 text-center">
                <p class="text-2xl font-bold text-cyan-600">RWF {{ number_format($summary['avg_fare'] ?? 0, 0) }}</p>
                <p class="text-xs text-gray-500">Avg Fare</p>
            </div>
        </div>

        @if($dailyStats->count() > 0)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Daily Breakdown</h3>
            <div class="flex items-end space-x-2 h-40">
                @foreach($dailyStats as $stat)
                <div class="flex-1 flex flex-col items-center">
                    <span class="text-xs text-gray-500 mb-1">{{ $stat->completed }}</span>
                    <div class="w-full bg-gradient-to-t from-green-500 to-emerald-400 rounded-t-lg transition-all" 
                         style="height: {{ max(($stat->completed / $dailyStats->max('completed')) * 100, 5) }}%"></div>
                    <span class="text-xs text-gray-500 mt-1">{{ \Carbon\Carbon::parse($stat->date)->format('d') }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
