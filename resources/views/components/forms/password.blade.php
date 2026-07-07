@props([
    'label' => null,
    'name',
    'required' => false,
    'placeholder' => '••••••••',
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
@endphp

<div class="w-full" x-data="{ show: false }">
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
            :type="show ? 'text' : 'password'" 
            name="{{ $name }}" 
            id="{{ $name }}" 
            placeholder="{{ $placeholder }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge([
                'class' => 'w-full pl-4 pr-10 py-2.5 rounded-xl text-sm border focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-200 ' . 
                ($hasError 
                    ? 'border-rose-300 dark:border-rose-900 bg-rose-50/10 focus:ring-rose-500' 
                    : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:ring-primary-500 dark:focus:ring-primary-400')
            ]) }}
        >
        
        <!-- Toggle visibility button -->
        <button 
            type="button" 
            @click="show = !show"
            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-650 dark:hover:text-slate-300 focus:outline-none"
        >
            <!-- Eye -->
            <svg x-show="show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
            </svg>
            <!-- Eye slash -->
            <svg x-show="!show" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" x-cloak>
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.024 10.024 0 014.168-5.33m2.593-1.8A9.972 9.972 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.4m-4.227-4.227l3-3M2 2l22 22" />
            </svg>
        </button>
    </div>

    @if($hasError)
        <p class="text-[10px] text-rose-500 font-semibold mt-1.5">{{ $errors->first($name) }}</p>
    @elseif($helper)
        <p class="text-[10px] text-slate-500 dark:text-slate-550 mt-1.5 leading-relaxed">{{ $helper }}</p>
    @endif
</div>
