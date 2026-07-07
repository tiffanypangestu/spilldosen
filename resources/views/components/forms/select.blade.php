@props([
    'label' => null,
    'name',
    'required' => false,
    'value' => null,
    'options' => [], // associative array [$value => $label]
    'placeholder' => null,
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
    $selected = old($name, $value);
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

    <select 
        name="{{ $name }}" 
        id="{{ $name }}" 
        {{ $required ? 'required' : '' }}
        {{ $attributes->merge([
            'class' => 'w-full px-4 py-2.5 rounded-xl text-sm border focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-200 ' . 
            ($hasError 
                ? 'border-rose-300 dark:border-rose-900 bg-rose-50/10 focus:ring-rose-500' 
                : 'border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:ring-primary-500 dark:focus:ring-primary-400')
        ]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach($options as $val => $lbl)
            <option value="{{ $val }}" {{ $selected == $val ? 'selected' : '' }}>{{ $lbl }}</option>
        @endforeach
        {{ $slot }}
    </select>

    @if($hasError)
        <p class="text-[10px] text-rose-500 font-semibold mt-1.5">{{ $errors->first($name) }}</p>
    @elseif($helper)
        <p class="text-[10px] text-slate-500 dark:text-slate-550 mt-1.5 leading-relaxed">{{ $helper }}</p>
    @endif
</div>
