<x-app-layout>
    <x-slot name="title">Customer Bookings</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Customer Bookings Report') }}</h2>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50 dark:bg-gray-900/50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Contact</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Total Bookings</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Completed</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Completion Rate</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <div class="w-8 h-8 rounded-full bg-green-500 flex items-center justify-center text-white text-sm font-semibold">{{ substr($customer->full_name, 0, 1) }}</div>
                            <span class="ml-2 text-sm font-medium text-gray-900 dark:text-white">{{ $customer->full_name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->phone }}<br>{{ $customer->email }}</td>
                    <td class="px-6 py-4 text-center text-sm font-medium">{{ $customer->rides_count }}</td>
                    <td class="px-6 py-4 text-center text-sm text-green-600 font-medium">{{ $customer->completed_rides }}</td>
                    <td class="px-6 py-4 text-center">
                        @php $rate = $customer->rides_count > 0 ? round(($customer->completed_rides / $customer->rides_count) * 100) : 0; @endphp
                        <span class="px-2 py-1 text-xs font-medium rounded-full {{ $rate >= 80 ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $rate }}%</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">No customers found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($customers->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">{{ $customers->links() }}</div>
        @endif
    </div>
</x-app-layout>
