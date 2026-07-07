@props([
    'align' => 'right',
    'width' => '48',
])

@php
    $alignmentClasses = [
        'left' => 'origin-top-left left-0',
        'right' => 'origin-top-right right-0',
        'top' => 'origin-bottom-right right-0 bottom-full mb-2',
    ];

    $widths = [
        '48' => 'w-48',
        '64' => 'w-64',
        '80' => 'w-80',
    ];

    $alignClass = $alignmentClasses[$align] ?? $alignmentClasses['right'];
    $widthClass = $widths[$width] ?? $widths['48'];
@endphp

<div class="relative inline-block text-left" x-data="{ open: false }" @click.away="open = false" @close.stop="open = false">
    <!-- Trigger -->
    <div @click="open = !open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <!-- Dropdown Content -->
    <div 
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute mt-2 rounded-xl shadow-xl bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 py-1 focus:outline-none z-50 overflow-hidden {{ $alignClass }} {{ $widthClass }}"
    >
        {{ $content }}
    </div>
</div>
