@props([
    'hover' => false,
    'loading' => false,
    'header' => null,
    'footer' => null,
])

<div {{ $attributes->merge([
    'class' => 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl relative overflow-hidden flex flex-col justify-between ' .
    ($hover ? 'hover:shadow-md hover:border-slate-350 dark:hover:border-slate-700 transition-all duration-200' : 'shadow-sm')
]) }}>
    <!-- Loading Overlay -->
    @if($loading)
        <div class="absolute inset-0 bg-slate-50/50 dark:bg-slate-950/50 backdrop-blur-[1px] flex items-center justify-center z-20">
            <svg class="animate-spin h-8 w-8 text-primary-600 dark:text-primary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </div>
    @endif

    <!-- Card Header -->
    @if($header)
        <div class="px-5 py-4 border-b border-slate-100 dark:border-slate-850">
            {{ $header }}
        </div>
    @endif

    <!-- Card Body -->
    <div class="p-5 flex-grow">
        {{ $slot }}
    </div>

    <!-- Card Footer -->
    @if($footer)
        <div class="px-5 py-3.5 bg-slate-50 dark:bg-slate-900/50 border-t border-slate-100 dark:border-slate-850">
            {{ $footer }}
        </div>
    @endif
</div>
