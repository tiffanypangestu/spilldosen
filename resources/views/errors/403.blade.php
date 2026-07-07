@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 px-4">
    <div class="text-center max-w-md w-full bg-white dark:bg-slate-900 shadow-xl rounded-2xl border border-slate-100 dark:border-slate-800 p-8">
        <div class="p-4 bg-rose-50 dark:bg-rose-950/30 text-rose-500 rounded-full inline-flex mb-6">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m0-6v2m0-6h.01M4.93 19h14.14c1.25 0 1.88-1.52.99-2.42L12.99 4.43a1.42 1.42 0 00-1.98 0L3.94 16.58c-.89.9-.26 2.42.99 2.42z" />
            </svg>
        </div>
        <h1 class="text-6xl font-black text-slate-900 dark:text-white mb-2">403</h1>
        <h2 class="text-lg font-bold text-slate-800 dark:text-slate-100 mb-4">Akses Ditolak</h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mb-6 leading-relaxed">
            Maaf, Anda tidak memiliki izin untuk mengakses halaman ini. Periksa kembali peran atau otorisasi akun Anda.
        </p>
        <a href="/" class="inline-flex items-center px-4 py-2 border border-transparent text-xs font-semibold rounded-xl text-white bg-primary-600 hover:bg-primary-700 focus:outline-none transition-colors duration-200">
            Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
