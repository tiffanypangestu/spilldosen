@props([
    'label' => null,
    'name',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'value' => null,
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
    $oldValue = old($name, $value);
@endphp

<div class="w-full">
    @if($label)
        <label for="{{ $name }}" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-rose-500 font-bold">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        <input 
            type="{{ $type }}" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            placeholder="{{ $placeholder }}"
            value="{{ $oldValue }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge([
                'class' => 'w-full px-4 py-2.5 rounded-xl text-sm border focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-200 ' . 
                ($hasError 
                    ? 'border-rose-300 dark:border-rose-900 bg-rose-50/10 focus:ring-rose-500' 
                    : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:ring-primary-500 dark:focus:ring-primary-400')
            ]) }}
        >
        @if($hasError)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                <svg class="h-5 w-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
            </div>
        @endif
    </div>

    @if($hasError)
        <p class="text-[10px] text-rose-500 font-semibold mt-1.5">{{ $errors->first($name) }}</p>
    @elseif($helper)
        <p class="text-[10px] text-slate-500 dark:text-slate-550 mt-1.5 leading-relaxed">{{ $helper }}</p>
    @endif
</div>
