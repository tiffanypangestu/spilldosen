@props([
    'label',
    'name',
    'value' => '1',
    'checked' => false,
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
    $isChecked = old($name) ? true : ($checked ? true : false);
@endphp

<div class="flex items-start">
    <div class="flex items-center h-5">
        <input 
            type="checkbox" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            value="{{ $value }}"
            {{ $isChecked ? 'checked' : '' }}
            {{ $attributes->merge([
                'class' => 'h-4 w-4 text-primary-600 focus:ring-primary-500 border-slate-300 rounded dark:border-slate-700 dark:bg-slate-900'
            ]) }}
        >
    </div>
    <div class="ml-3 text-xs">
        <label for="{{ $name }}" class="font-semibold text-slate-700 dark:text-slate-300 select-none cursor-pointer">{{ $label }}</label>
        @if($hasError)
            <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $errors->first($name) }}</p>
        @elseif($helper)
            <p class="text-[10px] text-slate-500 dark:text-slate-500 mt-0.5 leading-relaxed">{{ $helper }}</p>
        @endif
    </div>
</div>
