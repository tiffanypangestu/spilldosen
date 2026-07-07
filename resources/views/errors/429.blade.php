@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 px-4">
    <div class="text-center max-w-md w-full bg-white dark:bg-slate-900 shadow-xl rounded-2xl border border-slate-100 dark:border-slate-800 p-8">
        <div class="p-4 bg-orange-50 dark:bg-orange-950/30 text-orange-500 rounded-full inline-flex mb-6">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
        </div>
        <h1 class="text-6xl font-black text-slate-900 dark:text-white mb-2">429</h1>
        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Terlalu Banyak Permintaan</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
            Anda mengirim terlalu banyak permintaan dalam waktu singkat. Silakan tunggu beberapa saat sebelum mencoba kembali.
        </p>
        <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-semibold rounded-xl text-white bg-primary-600 hover:bg-primary-700 focus:outline-none transition-colors duration-200">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
