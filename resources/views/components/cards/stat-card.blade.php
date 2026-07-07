@props([
    'title',
    'value',
    'icon' => null,
    'growth' => null, // e.g. 12.5 or -3.4
    'growthLabel' => 'dibanding bulan lalu',
])

<x-cards.card>
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ $title }}</p>
            <h3 class="text-2xl font-black text-slate-900 dark:text-white mt-1.5">{{ $value }}</h3>
        </div>
        @if($icon)
            <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-xl">
                {!! $icon !!}
            </div>
        @endif
    </div>

    @if($growth !== null)
        <div class="mt-4 flex items-center space-x-1.5 text-xs">
            @if($growth >= 0)
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-lg font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400">
                    <svg class="h-3.5 w-3.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                    +{{ $growth }}%
                </span>
            @else
                <span class="inline-flex items-center px-1.5 py-0.5 rounded-lg font-bold bg-rose-50 text-rose-700 dark:bg-rose-950/20 dark:text-rose-400 font-bold">
                    <svg class="h-3.5 w-3.5 mr-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6" />
                    </svg>
                    {{ $growth }}%
                </span>
            @endif
            <span class="text-slate-500 dark:text-slate-400 font-medium">{{ $growthLabel }}</span>
        </div>
    @endif
</x-cards.card>
