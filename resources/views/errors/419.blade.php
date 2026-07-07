@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 px-4">
    <div class="text-center max-w-md w-full bg-white dark:bg-slate-900 shadow-xl rounded-2xl border border-slate-100 dark:border-slate-800 p-8">
        <div class="p-4 bg-amber-50 dark:bg-amber-950/30 text-amber-500 rounded-full inline-flex mb-6">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h1 class="text-6xl font-black text-slate-900 dark:text-white mb-2">419</h1>
        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Sesi Telah Kedaluwarsa</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
            Halaman kedaluwarsa karena tidak ada aktivitas dalam waktu lama. Silakan segarkan halaman dan coba kembali.
        </p>
        <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-semibold rounded-xl text-white bg-primary-600 hover:bg-primary-700 focus:outline-none transition-colors duration-200">
            Segarkan Halaman
        </a>
    </div>
</div>
@endsection
