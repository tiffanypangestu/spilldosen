@props([
    'type' => 'spinner',
    'rows' => 4,
    'cols' => 3
])

@if($type === 'spinner')
    <div class="flex items-center justify-center p-4">
        <svg class="animate-spin h-8 w-8 text-primary-600 dark:text-primary-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
    </div>
@elseif($type === 'table')
    <div class="animate-pulse space-y-4 w-full">
        <div class="h-8 bg-slate-200 dark:bg-slate-800 rounded-lg w-full"></div>
        @for($i = 0; $i < $rows; $i++)
            <div class="flex space-x-4">
                @for($j = 0; $j < $cols; $j++)
                    <div class="h-6 bg-slate-100 dark:bg-slate-900 rounded-md flex-1"></div>
                @endfor
            </div>
        @endfor
    </div>
@elseif($type === 'card')
    <div class="animate-pulse flex flex-col p-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 space-y-3 w-full">
        <div class="flex items-center space-x-3">
            <div class="rounded-full bg-slate-200 dark:bg-slate-800 h-10 w-10"></div>
            <div class="flex-1 space-y-2">
                <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded-md w-3/4"></div>
                <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-1/2"></div>
            </div>
        </div>
        <div class="space-y-2 pt-2">
            <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-full"></div>
            <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-5/6"></div>
            <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-2/3"></div>
        </div>
    </div>
@elseif($type === 'profile')
    <div class="animate-pulse flex flex-col items-center p-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-150 dark:border-slate-800 space-y-4 w-full">
        <div class="rounded-full bg-slate-200 dark:bg-slate-800 h-24 w-24"></div>
        <div class="h-4 bg-slate-200 dark:bg-slate-800 rounded-md w-1/2"></div>
        <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-1/3"></div>
        <div class="h-3 bg-slate-100 dark:bg-slate-900 rounded-md w-3/4 pt-4"></div>
    </div>
@endif
