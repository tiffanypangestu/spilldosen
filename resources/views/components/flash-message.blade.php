<div
    x-data="{ 
        show: false, 
        message: '', 
        type: 'success',
        init() {
            @if(session('success'))
                $nextTick(() => { this.trigger('{{ session('success') }}', 'success') });
            @elseif(session('warning'))
                $nextTick(() => { this.trigger('{{ session('warning') }}', 'warning') });
            @elseif(session('error'))
                $nextTick(() => { this.trigger('{{ session('error') }}', 'danger') });
            @elseif(session('info'))
                $nextTick(() => { this.trigger('{{ session('info') }}', 'info') });
            @endif
        },
        trigger(msg, typ) {
            this.message = msg;
            this.type = typ;
            this.show = true;
            setTimeout(() => { this.show = false }, 5000);
        }
    }"
    @flash.window="trigger($event.detail.message, $event.detail.type)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 transform translate-y-2 sm:translate-y-0 sm:translate-x-2"
    x-transition:enter-end="opacity-100 transform translate-y-0 sm:translate-x-0"
    x-transition:leave="transition ease-in duration-100"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="fixed bottom-5 right-5 z-50 max-w-md w-full bg-white dark:bg-slate-900 shadow-xl rounded-xl border border-slate-100 dark:border-slate-800 p-4 pointer-events-auto flex items-start space-x-3 overflow-hidden"
    x-cloak
>
    <!-- Icon container -->
    <div class="flex-shrink-0">
        <template x-if="type === 'success'">
            <div class="p-1.5 bg-emerald-50 dark:bg-emerald-950/30 text-emerald-500 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </template>
        <template x-if="type === 'warning'">
            <div class="p-1.5 bg-amber-50 dark:bg-amber-950/30 text-amber-500 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
        </template>
        <template x-if="type === 'danger'">
            <div class="p-1.5 bg-rose-50 dark:bg-rose-950/30 text-rose-500 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </template>
        <template x-if="type === 'info'">
            <div class="p-1.5 bg-blue-50 dark:bg-blue-950/30 text-blue-500 rounded-lg">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </template>
    </div>

    <!-- Message text -->
    <div class="flex-1 pt-0.5">
        <p class="text-sm font-semibold text-slate-900 dark:text-white" x-text="type === 'success' ? 'Sukses' : (type === 'warning' ? 'Peringatan' : (type === 'danger' ? 'Kesalahan' : 'Informasi'))"></p>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5" x-text="message"></p>
    </div>

    <!-- Close button -->
    <div class="flex-shrink-0 flex">
        <button @click="show = false" class="text-slate-400 hover:text-slate-500 dark:text-slate-500 dark:hover:text-slate-400 focus:outline-none">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
</div>
