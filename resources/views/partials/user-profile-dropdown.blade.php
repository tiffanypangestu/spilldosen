@if(auth()->check())
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" 
            @click.away="open = false" 
            class="flex text-sm rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900 focus:ring-primary-500 transition-all duration-200"
            aria-label="User Dropdown"
    >
        @if(auth()->user()->foto_profil)
            <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . auth()->user()->foto_profil) }}" alt="{{ auth()->user()->nama }}">
        @else
            <div class="h-8 w-8 rounded-full bg-primary-600 text-white flex items-center justify-center font-bold text-xs uppercase">
                {{ substr(auth()->user()->nama, 0, 2) }}
            </div>
        @endif
    </button>

    <!-- Dropdown menu -->
    <div x-show="open" 
         x-cloak
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="origin-top-right absolute right-0 mt-2 w-48 rounded-xl shadow-xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 py-1 focus:outline-none z-50 overflow-hidden"
    >
        <div class="px-4 py-3 border-b border-slate-100 dark:border-slate-850">
            <p class="text-xs text-slate-400 dark:text-slate-500 font-medium">Masuk sebagai</p>
            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate mt-0.5">{{ auth()->user()->nama }}</p>
            <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-primary-50 text-primary-700 dark:bg-primary-950/30 dark:text-primary-400 mt-1">
                {{ auth()->user()->role }}
            </span>
        </div>

        <a href="/profile/edit" class="flex items-center space-x-2 px-4 py-2 text-xs text-slate-700 dark:text-slate-350 hover:bg-slate-50 dark:hover:bg-slate-800/50 transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Edit Profil</span>
        </a>

        <!-- Logout Form -->
        <form method="POST" action="/logout" class="block w-full">
            @csrf
            <button type="submit" class="flex w-full items-center space-x-2 px-4 py-2 text-xs text-rose-600 dark:text-rose-450 hover:bg-rose-50 dark:hover:bg-rose-950/20 transition-colors text-left w-full">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
@endif
