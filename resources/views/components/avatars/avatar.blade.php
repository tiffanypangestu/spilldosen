@props([
    'src' => null,
    'name' => 'User',
    'size' => 'md',
    'online' => false,
])

@php
    $sizes = [
        'sm' => 'h-8 w-8 text-xs',
        'md' => 'h-12 w-12 text-sm',
        'lg' => 'h-16 w-16 text-lg',
    ];

    $indicatorSizes = [
        'sm' => 'h-2 w-2 ring-1 ring-white dark:ring-slate-900',
        'md' => 'h-3 w-3 ring-2 ring-white dark:ring-slate-900',
        'lg' => 'h-4 w-4 ring-2 ring-white dark:ring-slate-900',
    ];

    $sizeClass = $sizes[$size] ?? $sizes['md'];
    $indicatorClass = $indicatorSizes[$size] ?? $indicatorSizes['md'];
@endphp

<div class="relative inline-block flex-shrink-0 select-none">
    @if($src)
        <img class="{{ $sizeClass }} rounded-full object-cover border border-slate-100 dark:border-slate-800" src="{{ asset('storage/' . $src) }}" alt="{{ $name }}">
    @else
        <div class="{{ $sizeClass }} rounded-full bg-primary-100 dark:bg-slate-800 text-primary-700 dark:text-primary-400 font-extrabold flex items-center justify-center uppercase">
            {{ substr($name, 0, 2) }}
        </div>
    @endif

    @if($online)
        <span class="absolute bottom-0 right-0 block rounded-full bg-emerald-400 {{ $indicatorClass }}"></span>
    @endif
</div>
