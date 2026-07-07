@props([
    'variant' => 'info',
    'dismissible' => true,
    'autoClose' => false,
    'duration' => 5000,
])

@php
    $variants = [
        'success' => 'bg-emerald-50 dark:bg-emerald-950/20 border-emerald-200 dark:border-emerald-900/50 text-emerald-800 dark:text-emerald-400',
        'error' => 'bg-rose-50 dark:bg-rose-950/20 border-rose-200 dark:border-rose-900/50 text-rose-800 dark:text-rose-450',
        'warning' => 'bg-amber-50 dark:bg-amber-950/20 border-amber-200 dark:border-amber-900/50 text-amber-800 dark:text-amber-400',
        'info' => 'bg-blue-50 dark:bg-blue-950/20 border-blue-200 dark:border-blue-900/50 text-blue-800 dark:text-blue-400',
    ];

    $icons = [
        'success' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'error' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'warning' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        'info' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
    ];

    $variantClass = $variants[$variant] ?? $variants['info'];
    $iconSvg = $icons[$variant] ?? $icons['info'];
@endphp

<div 
    x-data="{ show: true, init() { if({{ $autoClose ? 'true' : 'false' }}) { setTimeout(() => this.show = false, {{ $duration }}) } } }"
    x-show="show"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    {{ $attributes->merge([
        'class' => "flex items-start p-4 border rounded-2xl $variantClass transition-all"
    ]) }}
>
    <!-- Icon -->
    <div class="flex-shrink-0 mr-3">
        {!! $iconSvg !!}
    </div>

    <!-- Content -->
    <div class="flex-grow text-xs leading-relaxed font-medium">
        {{ $slot }}
    </div>

    <!-- Dismiss button -->
    @if($dismissible)
        <div class="flex-shrink-0 ml-3">
            <button @click="show = false" class="hover:opacity-70 focus:outline-none transition-opacity">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    @endif
</div>
