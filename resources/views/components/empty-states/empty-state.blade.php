@props([
    'title' => 'Belum ada data',
    'description' => 'Data yang Anda cari tidak ditemukan atau belum tersedia.',
    'icon' => 'default'
])

<div class="flex flex-col items-center justify-center p-8 text-center bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-100 dark:border-slate-800">
    <div class="p-4 bg-slate-50 dark:bg-slate-800/50 rounded-full text-slate-400 dark:text-slate-500 mb-4">
        @if($icon === 'bookmark')
            <svg class="h-10 w-10 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.022H6.408a2.25 2.25 0 00-2.25 2.25v15.707l7.843-4.706 7.843 4.706V5.272a2.25 2.25 0 00-2.25-2.25z" />
            </svg>
        @elseif($icon === 'review')
            <svg class="h-10 w-10 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499c.173-.427.683-.427.856 0l1.854 4.586a.501.501 0 00.377.275l4.983.473c.461.044.646.611.303.921l-3.705 3.351a.501.501 0 00-.142.438l.942 4.908c.088.458-.401.812-.792.576l-4.407-2.656a.501.501 0 00-.472 0l-4.407 2.656c-.39.236-.88-.118-.792-.576l.942-4.908a.501.501 0 00-.142-.438L3.085 10.74c-.343-.31-.158-.877.303-.921l4.983-.473a.501.501 0 00.377-.275L11.48 3.5z" />
            </svg>
        @elseif($icon === 'discussion' || $icon === 'forum')
            <svg class="h-10 w-10 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 01.771-.339c.9-.048 1.79-.117 2.68-.207 1.584-.16 2.707-1.55 2.707-3.15V6.75C22.25 5.15 21.127 3.76 19.543 3.6c-4.92-.48-9.88-.48-14.8-.02-1.583.15-2.707 1.54-2.707 3.14v5.78z" />
            </svg>
        @elseif($icon === 'notification')
            <svg class="h-10 w-10 text-rose-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
            </svg>
        @elseif($icon === 'search')
            <svg class="h-10 w-10 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
            </svg>
        @else
            <svg class="h-10 w-10 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
        @endif
    </div>
    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1">{{ $title }}</h3>
    <p class="text-xs text-slate-550 dark:text-slate-400 max-w-sm mb-4 leading-relaxed">{{ $description }}</p>
    {{ $slot ?? '' }}
</div>
