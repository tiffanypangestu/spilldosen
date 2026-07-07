@props([
    'label',
    'name',
    'value' => '1',
    'checked' => false,
    'helper' => null,
])

@php
    $isChecked = old($name) ? true : ($checked ? true : false);
@endphp

<div class="flex items-center justify-between" x-data="{ checked: {{ $isChecked ? 'true' : 'false' }} }">
    <div class="flex flex-col flex-grow text-left">
        <label for="{{ $name }}" class="text-xs font-semibold text-slate-755 dark:text-slate-300 cursor-pointer select-none">{{ $label }}</label>
        @if($helper)
            <p class="text-[10px] text-slate-550 dark:text-slate-500 mt-0.5 leading-relaxed">{{ $helper }}</p>
        @endif
    </div>
    
    <button 
        type="button" 
        @click="checked = !checked"
        :class="checked ? 'bg-primary-600' : 'bg-slate-200 dark:bg-slate-800'"
        class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 focus:ring-offset-white dark:focus:ring-offset-slate-900"
    >
        <span 
            :class="checked ? 'translate-x-5' : 'translate-x-0'"
            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
        ></span>
    </button>
    
    <!-- Hidden input to submit form data -->
    <input type="hidden" name="{{ $name }}" :value="checked ? '{{ $value }}' : '0'">
</div>
