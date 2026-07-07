@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'loading' => false,
    'disabled' => false,
    'iconLeft' => null,
    'iconRight' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-semibold rounded-xl transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed select-none';
    
    $variants = [
        'primary' => 'bg-primary-600 hover:bg-primary-700 text-white focus:ring-primary-500 border border-transparent',
        'secondary' => 'bg-slate-200 hover:bg-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 text-slate-800 dark:text-slate-200 focus:ring-slate-500 border border-transparent',
        'success' => 'bg-emerald-600 hover:bg-emerald-700 text-white focus:ring-emerald-500 border border-transparent',
        'danger' => 'bg-rose-600 hover:bg-rose-700 text-white focus:ring-rose-500 border border-transparent',
        'warning' => 'bg-amber-500 hover:bg-amber-600 text-white focus:ring-amber-400 border border-transparent',
        'info' => 'bg-blue-600 hover:bg-blue-700 text-white focus:ring-blue-500 border border-transparent',
        'outline' => 'bg-transparent border border-slate-300 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-350 focus:ring-slate-500',
        'ghost' => 'bg-transparent hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-700 dark:text-slate-350 focus:ring-slate-500 border border-transparent',
    ];

    $sizes = [
        'xs' => 'text-[10px] px-2.5 py-1 space-x-1',
        'sm' => 'text-xs px-3.5 py-1.5 space-x-1.5',
        'md' => 'text-sm px-4.5 py-2 space-x-2',
        'lg' => 'text-base px-6 py-2.5 space-x-2.5',
    ];

    $variantClass = $variants[$variant] ?? $variants['primary'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $isDisabled = $disabled || $loading;
@endphp

<button 
    type="{{ $type }}" 
    {{ $isDisabled ? 'disabled' : '' }} 
    {{ $attributes->merge(['class' => "$baseClasses $variantClass $sizeClass"]) }}
>
    <!-- Loading Spinner -->
    @if($loading)
        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-current" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    @endif

    <!-- Left Icon (if not loading) -->
    @if($iconLeft && !$loading)
        <span class="flex-shrink-0">{!! $iconLeft !!}</span>
    @endif

    <span>{{ $slot }}</span>

    <!-- Right Icon -->
    @if($iconRight)
        <span class="flex-shrink-0">{!! $iconRight !!}</span>
    @endif
</button>
