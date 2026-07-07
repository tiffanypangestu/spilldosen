@php
    $unreadNotifications = auth()->check()
        ? auth()->user()->notifikasi()->where('sudah_dibaca', false)->latest()->take(5)->get()
        : collect();
    $unreadCount = $unreadNotifications->count();
@endphp

<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" @click.away="open = false"
        class="p-2 rounded-full text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors focus:outline-none relative"
        aria-label="Notification Dropdown">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        @if ($unreadCount > 0)
            <span
                class="absolute top-1.5 right-1.5 block h-2 w-2 rounded-full bg-rose-500 ring-2 ring-white dark:ring-slate-900"></span>
        @endif
    </button>

    <!-- Dropdown Content -->
    <div x-show="open" x-cloak x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="origin-top-right absolute right-0 mt-2 w-80 rounded-xl shadow-xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 py-1 focus:outline-none z-50 overflow-hidden">
        <div class="px-4 py-2.5 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">Notifikasi</span>
            @if ($unreadCount > 0)
                <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-rose-50 text-rose-700 dark:bg-rose-950/30 dark:text-rose-400">
                    {{ $unreadCount }} Baru
                </span>
            @endif
        </div>

        <div class="max-h-60 overflow-y-auto">
            @forelse($unreadNotifications as $notif)
                <a href="{{ route('notifications.show', $notif) }}"
                    class="block px-4 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors border-b border-slate-100 last:border-0 dark:border-slate-850">
                    <p class="text-xs font-semibold text-slate-800 dark:text-slate-250">{{ $notif->judul }}</p>
                    <p class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ $notif->pesan }}</p>
                    <p class="text-[9px] text-slate-400 dark:text-slate-500 mt-1">
                        {{ $notif->created_at->diffForHumans() }}</p>
                </a>
            @empty
                <div class="px-4 py-6 text-center text-slate-400 dark:text-slate-500">
                    <svg class="h-8 w-8 mx-auto stroke-1 mb-1.5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="text-xs">Tidak ada notifikasi baru</span>
                </div>
            @endforelse
        </div>

        @if ($unreadCount > 0)
            <div class="bg-slate-50 dark:bg-slate-900 border-t border-slate-100 dark:border-slate-800 text-center">
                <form action="{{ route('notifications.markAllRead') }}" method="POST" class="inline-block w-full">
                    @csrf
                    <button type="submit"
                        class="w-full py-2 text-xs font-medium text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-350 transition-colors">
                        Tandai semua dibaca
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
