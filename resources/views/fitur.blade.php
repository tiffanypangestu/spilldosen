@extends('layouts.public')

@section('title', 'Fitur Unggulan - SpillDosen AI')
@section('description', 'Jelajahi fitur unggulan SpillDosen AI yang dirancang khusus untuk mempermudah kehidupan akademik mahasiswa.')

@section('content')
    <!-- HERO TITLE -->
    <div class="relative pt-32 pb-12 overflow-hidden bg-radial-gradient">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-500/10 blur-[120px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest bg-primary-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-full">Fitur Utama</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">
                Fitur Unggulan <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">SpillDosen AI</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                Kami menyediakan instrumen analisis sentimen review dosen bertenaga AI dan portal planner kustomisasi pertama untuk menunjang rencana KRS semester kamu.
            </p>
        </div>
    </div>

    <!-- FEATURES SECTION -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature Card 1 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.243.58 1.8L16.037 12.8a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.385-1.8.58-1.8h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Review Dosen</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Baca ulasan nyata dari mahasiswa lain mengenai cara mengajar, bobot tugas, tingkat kesulitan ujian, dan transparansi nilai dosen secara terpercaya.
                    </p>
                </div>
                <!-- Feature Card 2 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">AI Summary</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Dapatkan ringkasan otomatis kecerdasan buatan dari ratusan review untuk memahami kepribadian dan taktik lulus KRS dosen dalam 5 detik.
                    </p>
                </div>
                <!-- Feature Card 3 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Semester Planner</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Rencanakan beban SKS dan mata kuliah pilihan per semester secara visual, lengkap dengan dosen pengampu pilihan terbaik Anda.
                    </p>
                </div>
                <!-- Feature Card 4 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Match Score</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Kecocokan gaya belajar: Dapatkan kalkulasi persentase kecocokan Anda dengan dosen berdasarkan preferensi cara mengajar mereka.
                    </p>
                </div>
                <!-- Feature Card 5 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 8v8m-4-5v5m-4-2v2M4 21h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Grade Predictor</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Hitung peluang nilai Anda (A/B/C) berdasarkan distribusi ulasan akademik nilai mahasiswa pada semester-semester sebelumnya.
                    </p>
                </div>
                <!-- Feature Card 6 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-100 dark:border-slate-800 shadow-xs hover:shadow-md transition-all duration-300 transform hover:-translate-y-1">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-2xl inline-block mb-6">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-3">Forum Diskusi</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Berbagi tips KRS, tukar ulasan, dan cari tahu informasi terhangat seputar dosen dan fakultas di kampus Anda secara aman.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="pt-20 pb-36 bg-slate-50 dark:bg-slate-950 relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-gradient-to-r from-primary-600 to-indigo-700 dark:from-primary-750 dark:to-indigo-900 rounded-3xl p-8 sm:p-12 text-center text-white shadow-xl relative overflow-hidden">
                <div class="relative z-10 space-y-6 max-w-2xl mx-auto">
                    <h2 class="text-2xl sm:text-3xl font-black">Ingin Mencoba Semua Fitur Ini?</h2>
                    <p class="text-xs sm:text-sm text-primary-100 max-w-lg mx-auto leading-relaxed">
                        Daftar sekarang gratis menggunakan email kampus kamu dan kelola KRS semester ini secara instan.
                    </p>
                    <div class="pt-2">
                        <a href="/register" class="inline-block px-8 py-3.5 bg-white hover:bg-slate-50 text-slate-900 text-xs font-black rounded-xl shadow-md transition-all duration-200 transform hover:-translate-y-0.5">
                            Daftar Akun Sekarang
                        </a>
                    </div>
                </div>
                <!-- Decoration -->
                <div class="absolute -right-20 -bottom-20 opacity-10 pointer-events-none">
                    <svg class="w-80 h-80" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                    </svg>
                </div>
            </div>
        </div>
    </section>
@endsection
