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
        @else
            <svg class="h-10 w-10 text-slate-400 dark:text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
            </svg>
        @endif
    </div>
    <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-200 mb-1">{{ $title }}</h3>
    <p class="text-xs text-slate-500 dark:text-slate-400 max-w-sm mb-4 leading-relaxed">{{ $description }}</p>
    {{ $slot ?? '' }}
</div>
