<x-app-layout>
    <x-slot name="title">Notifications</x-slot>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ __('Notifications') }}</h2>
            @if($notifications->where('is_read', false)->count() > 0)
            <form action="{{ route('notifications.mark-all-read') }}" method="POST">
                @csrf
                <button type="submit" class="text-sm text-blue-600 hover:text-blue-800 dark:text-blue-400 font-medium">Mark All as Read</button>
            </form>
            @endif
        </div>
    </x-slot>

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
        @if($notifications->count() > 0)
        <div class="divide-y divide-gray-200 dark:divide-gray-700">
            @foreach($notifications as $notif)
            <div class="flex items-start space-x-3 p-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors {{ !$notif->is_read ? 'bg-blue-50/50 dark:bg-blue-900/10' : '' }}">
                <div class="flex-shrink-0 mt-1">
                    <div class="w-3 h-3 rounded-full {{ $notif->is_read ? 'bg-gray-300 dark:bg-gray-600' : 'bg-blue-500' }}"></div>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white {{ !$notif->is_read ? 'font-semibold' : '' }}">{{ $notif->title }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $notif->message }}</p>
                        </div>
                        @if(!$notif->is_read)
                        <form action="{{ route('notifications.mark-read', $notif) }}" method="POST" class="ml-2">
                            @csrf
                            <button type="submit" class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 whitespace-nowrap">Mark Read</button>
                        </form>
                        @endif
                    </div>
                    <p class="text-xs text-gray-400 dark:text-gray-500 mt-2">{{ $notif->created_at->format('M d, Y H:i') }} • {{ $notif->created_at->diffForHumans() }}</p>
                </div>
            </div>
            @endforeach
        </div>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $notifications->links() }}
        </div>
        @else
        <div class="text-center py-12 text-gray-500">
            <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <p class="text-lg font-medium">No notifications</p>
            <p class="text-sm mt-1">You're all caught up!</p>
        </div>
        @endif
    </div>
</x-app-layout>
