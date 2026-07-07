@props([
    'label' => null,
    'name',
    'value' => null, // existing image path
    'required' => false,
    'helper' => null,
])

@php
    $hasError = $errors->has($name);
@endphp

<div class="w-full" x-data="{ 
    imageUrl: '{{ $value ? asset('storage/' . $value) : '' }}',
    fileChosen(event) {
        const file = event.target.files[0];
        if (file) {
            this.imageUrl = URL.createObjectURL(file);
        }
    }
}">
    @if($label)
        <label for="{{ $name }}" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-rose-500 font-bold">*</span>
            @endif
        </label>
    @endif

    <div class="flex items-center space-x-5">
        <!-- Preview box -->
        <div class="relative flex-shrink-0">
            <template x-if="imageUrl">
                <img :src="imageUrl" class="h-20 w-20 rounded-2xl object-cover border border-slate-200 dark:border-slate-800">
            </template>
            <template x-if="!imageUrl">
                <div class="h-20 w-20 rounded-2xl bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-850 flex items-center justify-center text-slate-400 dark:text-slate-500">
                    <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                    </svg>
                </div>
            </template>
        </div>

        <!-- Action choose -->
        <div class="flex-grow">
            <input 
                type="file" 
                name="{{ $name }}" 
                id="{{ $name }}" 
                accept="image/*"
                @change="fileChosen"
                {{ $required ? 'required' : '' }}
                {{ $attributes->merge([
                    'class' => 'block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 dark:file:bg-slate-800 dark:file:text-primary-450 hover:file:bg-primary-100 dark:hover:file:bg-slate-750 cursor-pointer'
                ]) }}
            >
            @if($hasError)
                <p class="text-[10px] text-rose-500 font-semibold mt-1">{{ $errors->first($name) }}</p>
            @elseif($helper)
                <p class="text-[10px] text-slate-500 dark:text-slate-500 mt-1 leading-relaxed">{{ $helper }}</p>
            @endif
        </div>
    </div>
</div>
