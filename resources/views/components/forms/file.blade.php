@props([
    'label' => null,
    'name',
    'required' => false,
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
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

    <div class="relative flex items-center justify-center border-2 border-dashed border-slate-300 dark:border-slate-800 hover:border-primary-500 dark:hover:border-primary-400 rounded-2xl p-6 bg-slate-50 dark:bg-slate-900 transition-colors duration-250 cursor-pointer">
        <input 
            type="file" 
            name="{{ $name }}" 
            id="{{ $name }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge([
                'class' => 'absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10'
            ]) }}
        >
        <div class="text-center">
            <svg class="mx-auto h-8 w-8 text-slate-400 dark:text-slate-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
            </svg>
            <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">Pilih berkas untuk diunggah</p>
            <p class="text-[10px] text-slate-500 dark:text-slate-500 mt-0.5">atau seret dan lepaskan berkas di sini</p>
        </div>
    </div>

    @if($hasError)
        <p class="text-[10px] text-rose-500 font-semibold mt-1.5">{{ $errors->first($name) }}</p>
    @elseif($helper)
        <p class="text-[10px] text-slate-500 dark:text-slate-550 mt-1.5 leading-relaxed">{{ $helper }}</p>
    @endif
</div>
