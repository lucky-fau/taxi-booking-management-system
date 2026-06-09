<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="py-8">
        <div class="text-center">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">You are logged in as <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6 max-w-3xl mx-auto">
                @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 hover:shadow-md hover:border-blue-300 transition-all">
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Admin Dashboard</h3>
                    <p class="text-sm text-gray-500 mt-1">Manage drivers, customers, rides & reports</p>
                </a>
                @endif

                @if(auth()->user()->isDriver())
                <a href="{{ route('driver.dashboard') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 hover:shadow-md hover:border-blue-300 transition-all">
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10m10 0h4m-4 0H9m4 0V7a1 1 0 011-1h3a1 1 0 011 1v9"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Driver Dashboard</h3>
                    <p class="text-sm text-gray-500 mt-1">View assigned rides and manage trips</p>
                </a>
                @endif

                @if(auth()->user()->isCustomer())
                <a href="{{ route('customer.dashboard') }}" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-8 hover:shadow-md hover:border-blue-300 transition-all">
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-500 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">My Dashboard</h3>
                    <p class="text-sm text-gray-500 mt-1">Book rides and view your history</p>
                </a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
