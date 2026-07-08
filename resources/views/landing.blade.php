@extends('layouts.public')

@section('content')

    <!-- HERO SECTION -->
    <section class="relative pt-32 pb-20 overflow-hidden bg-radial-gradient">
        <!-- background decorations -->
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-500/10 blur-[120px] pointer-events-none"></div>
        <div class="absolute top-1/3 -right-40 w-[450px] h-[450px] rounded-full bg-indigo-500/10 blur-[130px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center relative z-10">
            <!-- Text Content -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <div class="inline-flex items-center space-x-2 bg-primary-50 dark:bg-slate-800 border border-primary-100 dark:border-slate-750 px-3.5 py-1.5 rounded-full text-xs font-bold text-primary-750 dark:text-primary-400">
                    <span>✨ SpillDosen AI v1.0 Resmi Rilis</span>
                </div>
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 dark:text-white leading-[1.1] tracking-tight">
                    Pilih Dosen Terbaik untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">Semester Anda</span>.
                </h1>
                <p class="text-sm sm:text-base text-slate-550 dark:text-slate-400 leading-relaxed max-w-xl mx-auto lg:mx-0">
                    SpillDosen AI membantu mahasiswa menemukan dosen terbaik melalui review nyata, analisis sentimen kecerdasan buatan, statistik perkuliahan, dan perencana semester yang cerdas.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start space-y-3 sm:space-y-0 sm:space-x-4">
                    <!-- Primary CTA -->
                    <a href="/register" class="w-full sm:w-auto px-8 py-3.5 text-center text-sm font-bold text-white bg-gradient-to-r from-primary-600 to-indigo-600 hover:from-primary-500 hover:to-indigo-500 rounded-xl shadow-lg shadow-primary-500/30 transition-all duration-200 transform hover:-translate-y-0.5 hover:shadow-primary-500/50 hover:shadow-xl">
                        Mulai Sekarang ✨
                    </a>
                    <!-- Secondary CTA -->
                    <a href="/dosen" class="w-full sm:w-auto px-8 py-3.5 text-center text-sm font-bold text-primary-700 dark:text-primary-300 bg-primary-50 dark:bg-primary-950/30 hover:bg-primary-100 dark:hover:bg-primary-900/40 rounded-xl border border-primary-200 dark:border-primary-800/60 transition-all duration-200 transform hover:-translate-y-0.5">
                        Lihat Dosen →
                    </a>
                </div>
            </div>

            <!-- Vector Mockup Illustration -->
            <div class="lg:col-span-5 relative flex justify-center">
                <div class="relative w-full max-w-md bg-white dark:bg-slate-900 border border-slate-150 dark:border-slate-800 rounded-3xl p-6 shadow-2xl relative">
                    <!-- Fake Card Header -->
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="h-10 w-10 rounded-full bg-primary-100 flex items-center justify-center font-bold text-primary-600">AI</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Prof. Dr. Ir. Budi Setiawan</h4>
                            <p class="text-[10px] text-slate-400">Teknik Elektro & Informatika</p>
                        </div>
                    </div>
                    <!-- Stats preview -->
                    <div class="space-y-4">
                        <div class="p-3.5 bg-slate-50 dark:bg-slate-850 rounded-2xl flex items-center justify-between border border-slate-100 dark:border-slate-800">
                            <span class="text-[10px] font-bold text-slate-500">Analisis Sentimen AI</span>
                            <span class="px-2 py-0.5 text-[9px] bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400 rounded-full font-bold">Positif 94%</span>
                        </div>
                        <div class="p-3.5 bg-slate-50 dark:bg-slate-850 rounded-2xl flex items-center justify-between border border-slate-100 dark:border-slate-800">
                            <span class="text-[10px] font-bold text-slate-500">Tingkat Kesulitan KRS</span>
                            <span class="text-xs font-bold text-amber-500">★★☆☆☆ Mudah</span>
                        </div>
                    </div>
                    <!-- Accent graph -->
                    <div class="mt-6 h-28 bg-gradient-to-t from-primary-500/10 to-indigo-600/5 dark:from-slate-850/50 rounded-2xl border border-slate-100 dark:border-slate-800 p-3 flex items-end justify-between relative overflow-hidden">
                        <div class="h-10 bg-primary-400 w-8 rounded-lg"></div>
                        <div class="h-16 bg-primary-500 w-8 rounded-lg"></div>
                        <div class="h-24 bg-primary-600 w-8 rounded-lg"></div>
                        <div class="h-20 bg-indigo-500 w-8 rounded-lg"></div>
                        <div class="h-14 bg-indigo-400 w-8 rounded-lg"></div>
                        <!-- Floating badge -->
                        <div class="absolute top-3 right-3 bg-white dark:bg-slate-900 py-1 px-2.5 rounded-xl border border-slate-100 dark:border-slate-800 text-[9px] font-black text-slate-700 dark:text-slate-350">
                            ★ 4.8 / 5.0 Rating
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS COUNTER -->
    <section class="py-12 bg-white dark:bg-slate-900 border-y border-slate-100 dark:border-slate-850 relative z-10" 
             x-data="{
                 shown: false,
                 mahasiswa: 0,
                 dosen: 0,
                 review: 0,
                 mataKuliah: 0,
                 animateValue(prop, start, end, duration) {
                     let range = end - start;
                     let current = start;
                     let increment = end > start ? 1 : -1;
                     let stepTime = Math.abs(Math.floor(duration / range));
                     let timer = setInterval(() => {
                         current += increment;
                         this[prop] = current;
                         if (current == end) {
                             clearInterval(timer);
                         }
                     }, stepTime);
                 },
                 triggerAnimation() {
                     if (!this.shown) {
                         this.shown = true;
                         this.animateValue('mahasiswa', 0, 10, 800);
                         this.animateValue('dosen', 0, 15, 800);
                         this.animateValue('review', 0, 20, 800);
                         this.animateValue('mataKuliah', 0, 12, 800);
                     }
                 }
             }"
             @scroll.window="
                 let top = $el.getBoundingClientRect().top;
                 if(top < window.innerHeight - 100) {
                     triggerAnimation();
                 }
             "
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <!-- Stats Item 1 -->
                <div>
                    <h3 class="text-3xl sm:text-4xl font-extrabold text-primary-600 dark:text-primary-400">
                        <span x-text="mahasiswa">0</span>.<span x-text="shown ? '000+' : '000+'">000+</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5 font-semibold">Mahasiswa Terdaftar</p>
                </div>
                <!-- Stats Item 2 -->
                <div>
                    <h3 class="text-3xl sm:text-4xl font-extrabold text-indigo-600 dark:text-indigo-400">
                        <span x-text="dosen">0</span><span x-text="shown ? '+' : '+'">+</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5 font-semibold">Dosen Terindeks</p>
                </div>
                <!-- Stats Item 3 -->
                <div>
                    <h3 class="text-3xl sm:text-4xl font-extrabold text-primary-600 dark:text-primary-400">
                        <span x-text="review">0</span>.<span x-text="shown ? '000+' : '000+'">000+</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5 font-semibold">Ulasan Jujur</p>
                </div>
                <!-- Stats Item 4 -->
                <div>
                    <h3 class="text-3xl sm:text-4xl font-extrabold text-indigo-600 dark:text-indigo-400">
                        <span x-text="mataKuliah">0</span><span x-text="shown ? '+' : '+'">+</span>
                    </h3>
                    <p class="text-xs text-slate-500 mt-1.5 font-semibold">Mata Kuliah</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR UNGGULAN -->
    <section id="fitur" class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Platform Mahasiswa</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Ubah Cara Anda Memilih Dosen</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    SpillDosen AI menyediakan fitur-fitur modern untuk memudahkan perencanaan kuliah semesteran Anda secara transparan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Feature Card 1 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.243.58 1.8L16.037 12.8a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.385-1.8.58-1.8h4.907a1 1 0 00.95-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Review Dosen</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Baca ulasan nyata dari mahasiswa lain mengenai cara mengajar, bobot tugas, tingkat kesulitan ujian, dan transparansi nilai dosen.
                    </p>
                </div>
                <!-- Feature Card 2 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">AI Summary</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Dapatkan ringkasan otomatis kecerdasan buatan dari ratusan review untuk memahami kepribadian dan taktik lulus KRS dosen dalam 5 detik.
                    </p>
                </div>
                <!-- Feature Card 3 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Semester Planner</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Rencanakan beban SKS dan mata kuliah pilihan per semester secara visual, lengkap dengan dosen pengampu pilihan terbaik Anda.
                    </p>
                </div>
                <!-- Feature Card 4 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Match Score</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Kecocokan gaya belajar: Dapatkan kalkulasi persentase kecocokan Anda dengan dosen berdasarkan preferensi cara mengajar mereka.
                    </p>
                </div>
                <!-- Feature Card 5 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-primary-50 dark:bg-slate-800 text-primary-600 dark:text-primary-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 8v8m-4-5v5m-4-2v2M4 21h16a2 2 0 002-2V7a2 2 0 00-2-2H4a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Grade Predictor</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Hitung peluang nilai Anda (A/B/C) berdasarkan distribusi ulasan akademik nilai mahasiswa pada semester-semester sebelumnya.
                    </p>
                </div>
                <!-- Feature Card 6 -->
                <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs hover:shadow-md transition-shadow">
                    <div class="p-3 bg-indigo-50 dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 rounded-xl inline-block mb-4">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900 dark:text-white mb-2">Forum Diskusi</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-450 leading-relaxed">
                        Berbagi tips KRS, tukar ulasan, dan cari tahu informasi terhangat seputar dosen dan fakultas di kampus Anda secara aman.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- DOSEN POPULER -->
    <section id="dosen" class="py-24 bg-white dark:bg-slate-900 overflow-hidden relative" 
             x-data="{ 
                 active: 0, 
                 max: {{ count($popularLecturers) > 0 ? count($popularLecturers) - 1 : 0 }},
                 prev() { this.active = this.active === 0 ? this.max : this.active - 1 },
                 next() { this.active = this.active === this.max ? 0 : this.active + 1 }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col sm:flex-row items-start sm:items-end justify-between gap-4">
                <div class="space-y-3">
                    <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Dosen Favorit</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Dosen Pilihan Mahasiswa</h2>
                </div>
                <div class="flex items-center space-x-2">
                    <button @click="prev" class="p-2.5 rounded-xl border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 focus:outline-none transition-colors">
                        <svg class="h-5 w-5 text-slate-655" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button @click="next" class="p-2.5 rounded-xl bg-primary-600 hover:bg-primary-700 text-white focus:outline-none transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Carousel Wrapper -->
            <div class="relative w-full overflow-hidden">
                <div class="flex transition-transform duration-300 ease-out" 
                     :style="'transform: translateX(-' + (active * 100) + '%)'"
                     class="w-full">
                    @forelse($popularLecturers as $dosen)
                        <div class="w-full md:w-1/2 lg:w-1/3 flex-shrink-0 px-4">
                            <div class="bg-slate-50 dark:bg-slate-850 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 relative flex flex-col justify-between h-64">
                                <div>
                                    <div class="flex items-center space-x-4 mb-4">
                                        <div class="h-12 w-12 rounded-full bg-primary-100 dark:bg-slate-800 flex items-center justify-center font-bold text-primary-600 dark:text-primary-400 text-sm">
                                            {{ substr($dosen->nama, 0, 2) }}
                                        </div>
                                        <div>
                                            <h3 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-1">{{ $dosen->nama }}</h3>
                                            <p class="text-[9px] text-slate-400 mt-0.5 line-clamp-1">{{ $dosen->jurusan->nama ?? 'Jurusan' }}</p>
                                        </div>
                                    </div>
                                    <div class="space-y-1 text-xs">
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Rating:</span>
                                            <span class="font-extrabold text-amber-500">★ {{ number_format($dosen->reviews_avg_kualitas_mengajar ?? 4.5, 1) }} / 5.0</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-500">Ulasan:</span>
                                            <span class="font-bold text-slate-700 dark:text-slate-300">{{ $dosen->reviews_count }} Ulasan</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="pt-4 border-t border-slate-200/50 dark:border-slate-800">
                                    <a href="/login" class="block w-full py-2 text-center text-[10px] font-bold text-white bg-primary-600 hover:bg-primary-700 rounded-xl transition-colors">
                                        Lihat Profil Lengkap
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="w-full py-12 text-center">
                            <span class="text-xs text-slate-400">Belum ada data dosen terpopuler.</span>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    <!-- MATA KULIAH POPULER -->
    <section id="matakuliah" class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Kurikulum Terpopuler</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Mata Kuliah Paling Banyak Direview</h2>
                <p class="text-xs text-slate-500 dark:text-slate-405 leading-relaxed">
                    Daftar mata kuliah dengan interaksi review dan perencanaan KRS tertinggi dari berbagai fakultas.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($popularCourses as $mk)
                    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 flex flex-col justify-between h-48 shadow-xs">
                        <div>
                            <span class="px-2 py-0.5 text-[9px] bg-indigo-50 text-indigo-700 dark:bg-indigo-950/20 dark:text-indigo-400 rounded-full font-bold">
                                SKS: {{ $mk->sks }} &middot; Sem: {{ $mk->semester }}
                            </span>
                            <h3 class="text-xs font-bold text-slate-900 dark:text-white mt-3 line-clamp-2 leading-relaxed">{{ $mk->nama }}</h3>
                            <p class="text-[9px] text-slate-400 mt-1 line-clamp-1">{{ $mk->jurusan->nama ?? 'Jurusan' }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between text-[10px] text-slate-500">
                            <span>{{ $mk->reviews_count }} Ulasan</span>
                            <a href="/login" class="font-bold text-primary-600 dark:text-primary-400 hover:underline">Detail &rarr;</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <span class="text-xs text-slate-400">Belum ada data mata kuliah terpopuler.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- REVIEW TERBARU -->
    <section class="py-24 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Umpan Balik Terbaru</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Ulasan Mahasiswa Terbaru</h2>
                <p class="text-xs text-slate-500 dark:text-slate-405 leading-relaxed">
                    Lihat apa kata mahasiswa mengenai dosen pengampu mata kuliah mereka minggu ini.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($latestReviews as $review)
                    <div class="bg-slate-50 dark:bg-slate-850 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 flex flex-col justify-between h-64 relative shadow-xs">
                        <div>
                            <!-- User Profile -->
                            <div class="flex items-center space-x-3 mb-4">
                                <div class="h-9 w-9 rounded-full bg-slate-200 flex items-center justify-center font-bold text-slate-600 text-xs">
                                    {{ $review->anonim ? 'A' : substr($review->user->nama ?? 'M', 0, 1) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-white">
                                        {{ $review->anonim ? 'Mahasiswa Anonim' : ($review->user->nama ?? 'Mahasiswa') }}
                                    </h4>
                                    <div class="flex items-center text-amber-500 text-[9px] mt-0.5">
                                        ★★★★★ <span class="text-slate-400 dark:text-slate-500 ml-1.5 font-semibold">Tingkat Kesulitan: {{ $review->tingkat_kesulitan }}/5</span>
                                    </div>
                                </div>
                            </div>
                            <!-- Snippet -->
                            <h5 class="text-xs font-bold text-slate-800 dark:text-slate-200 mb-1.5 line-clamp-1">"{{ $review->judul }}"</h5>
                            <p class="text-xs text-slate-550 dark:text-slate-400 line-clamp-3 leading-relaxed">
                                {{ $review->isi_review }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-200/50 dark:border-slate-800 text-[10px] text-slate-400 flex items-center justify-between">
                            <span class="line-clamp-1">Dosen: {{ $review->dosen->nama ?? 'Dosen' }}</span>
                            <span>{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center">
                        <span class="text-xs text-slate-400">Belum ada review terbaru.</span>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- UNIVERSITAS DI PULAU JAWA -->
    <section id="universitas" class="py-24 bg-white dark:bg-slate-900 relative overflow-hidden">
        <!-- Background decoration -->
        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-indigo-500/5 blur-[100px] pointer-events-none"></div>
        <div class="absolute -bottom-20 -left-20 w-72 h-72 rounded-full bg-primary-500/5 blur-[80px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12 relative z-10"
             x-data="{
                 activeCity: 'Semua',
                 cities: ['Semua', ...new Set({{ json_encode($universitasJawa->pluck('kota')->unique()->sort()->values()->toArray()) }}.map(c => c))],
                 universities: {{ $universitasJawa->map(fn($u) => ['nama' => $u->universitas, 'kota' => $u->kota, 'fakultas' => $u->fakultas_count])->values()->toJson() }},
                 get filtered() {
                     if (this.activeCity === 'Semua') return this.universities;
                     return this.universities.filter(u => u.kota === this.activeCity);
                 },
                 cityColors: {
                     'Bandung': 'from-violet-500 to-purple-600',
                     'Yogyakarta': 'from-amber-500 to-orange-600',
                     'Surabaya': 'from-rose-500 to-pink-600',
                     'Semarang': 'from-teal-500 to-emerald-600',
                     'Bogor': 'from-green-500 to-lime-600',
                     'Malang': 'from-cyan-500 to-sky-600',
                     'Solo': 'from-orange-500 to-red-500',
                     'Jember': 'from-fuchsia-500 to-violet-600',
                 },
                 getGradient(kota) {
                     return this.cityColors[kota] || 'from-primary-500 to-indigo-600';
                 },
                 getInitial(nama) {
                     const words = nama.split(' ');
                     if (words.length >= 2) return words[0][0] + words[1][0];
                     return nama.substring(0, 2);
                 }
             }">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto space-y-4">
                <div class="inline-flex items-center space-x-2 bg-indigo-50 dark:bg-slate-800 border border-indigo-100 dark:border-slate-750 px-3.5 py-1.5 rounded-full">
                    <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">🏛️ Jaringan Kampus</span>
                </div>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">
                    Universitas di <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-primary-600">Pulau Jawa</span>
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed max-w-lg mx-auto">
                    SpillDosen AI hadir untuk mahasiswa di berbagai universitas unggulan di seluruh Pulau Jawa. Temukan dosen dan ulasan dari kampus-kampus terbaik.
                </p>
            </div>

            <!-- City Filter Tabs -->
            <div class="flex flex-wrap items-center justify-center gap-2">
                <template x-for="city in cities" :key="city">
                    <button
                        @click="activeCity = city"
                        :class="activeCity === city
                            ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-md shadow-slate-900/20 scale-105'
                            : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 hover:bg-slate-900 dark:hover:bg-white hover:text-white dark:hover:text-slate-900'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200"
                        x-text="city"
                    ></button>
                </template>
            </div>

            <!-- University Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
                <template x-for="(uni, index) in filtered" :key="uni.nama">
                    <div class="group relative bg-slate-50 dark:bg-slate-850 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-5 flex flex-col gap-4 hover:shadow-xl hover:-translate-y-1 transition-all duration-300 overflow-hidden cursor-pointer"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0">

                        <!-- Gradient blob on hover -->
                        <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"
                             :class="'bg-gradient-to-br ' + getGradient(uni.kota) + '/5'"></div>

                        <!-- University Icon + Name -->
                        <div class="relative flex items-center space-x-3">
                            <div class="flex-shrink-0 h-11 w-11 rounded-xl flex items-center justify-center text-white text-xs font-black shadow-lg"
                                 :class="'bg-gradient-to-br ' + getGradient(uni.kota)">
                                <span x-text="getInitial(uni.nama)"></span>
                            </div>
                            <div class="min-w-0">
                                <h3 class="text-xs font-bold text-slate-900 dark:text-white leading-tight line-clamp-2" x-text="uni.nama"></h3>
                            </div>
                        </div>

                        <!-- City Badge + Faculty count -->
                        <div class="relative flex items-center justify-between">
                            <div class="flex items-center space-x-1.5">
                                <svg class="h-3 w-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="text-[10px] font-semibold text-slate-500 dark:text-slate-400" x-text="uni.kota"></span>
                            </div>
                            <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full text-[9px] font-bold bg-primary-50 dark:bg-primary-950/30 text-primary-700 dark:text-primary-400 border border-primary-100 dark:border-primary-800/50">
                                <svg class="h-2.5 w-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span x-text="uni.fakultas + ' Fakultas'"></span>
                            </span>
                        </div>

                        <!-- Bottom CTA -->
                        <div class="relative pt-3 border-t border-slate-200/60 dark:border-slate-800">
                            <a href="/dosen" class="block w-full text-center py-1.5 text-[10px] font-bold text-primary-600 dark:text-primary-400 hover:text-primary-700 dark:hover:text-primary-300 group-hover:bg-primary-50 dark:group-hover:bg-primary-950/20 rounded-lg transition-colors duration-200">
                                Jelajahi Dosen →
                            </a>
                        </div>
                    </div>
                </template>

                <!-- Empty state -->
                <div x-show="filtered.length === 0" class="col-span-full py-16 text-center">
                    <div class="h-16 w-16 rounded-2xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center mx-auto mb-4">
                        <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <p class="text-xs text-slate-400 font-medium">Belum ada universitas untuk kota ini.</p>
                </div>
            </div>

            <!-- Summary Stats Row -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4">
                <div class="bg-gradient-to-br from-primary-50 to-indigo-50 dark:from-slate-800 dark:to-slate-850 border border-primary-100 dark:border-slate-750 rounded-2xl p-4 text-center">
                    <span class="text-2xl font-black text-primary-600 dark:text-primary-400">{{ $universitasJawa->count() }}</span>
                    <p class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mt-1">Universitas</p>
                </div>
                <div class="bg-gradient-to-br from-indigo-50 to-violet-50 dark:from-slate-800 dark:to-slate-850 border border-indigo-100 dark:border-slate-750 rounded-2xl p-4 text-center">
                    <span class="text-2xl font-black text-indigo-600 dark:text-indigo-400">{{ $universitasJawa->sum('fakultas_count') }}</span>
                    <p class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mt-1">Fakultas Terindeks</p>
                </div>
                <div class="bg-gradient-to-br from-teal-50 to-emerald-50 dark:from-slate-800 dark:to-slate-850 border border-teal-100 dark:border-slate-750 rounded-2xl p-4 text-center">
                    <span class="text-2xl font-black text-teal-600 dark:text-teal-400">{{ $universitasJawa->pluck('kota')->unique()->count() }}</span>
                    <p class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mt-1">Kota Terjangkau</p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 dark:from-slate-800 dark:to-slate-850 border border-amber-100 dark:border-slate-750 rounded-2xl p-4 text-center">
                    <span class="text-2xl font-black text-amber-600 dark:text-amber-400">Jawa</span>
                    <p class="text-[10px] font-semibold text-slate-500 dark:text-slate-400 mt-1">Pulau</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CARA KERJA -->
    <section class="py-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Panduan Penggunaan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">4 Langkah Memilih Dosen</h2>
            </div>

            <!-- Steps timeline -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Step 1 -->
                <div class="text-center space-y-3">
                    <div class="h-12 w-12 rounded-2xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 flex items-center justify-center font-black mx-auto shadow-md">1</div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white">Cari Dosen</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-450 leading-relaxed max-w-[200px] mx-auto">Cari nama dosen atau nama mata kuliah di kotak pencarian utama.</p>
                </div>
                <!-- Step 2 -->
                <div class="text-center space-y-3">
                    <div class="h-12 w-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-black mx-auto shadow-md">2</div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white">Lihat Statistik</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-450 leading-relaxed max-w-[200px] mx-auto">Periksa skor kecocokan, kesulitan tugas, serta persentase grade kelulusan.</p>
                </div>
                <!-- Step 3 -->
                <div class="text-center space-y-3">
                    <div class="h-12 w-12 rounded-2xl bg-slate-900 dark:bg-white text-white dark:text-slate-900 flex items-center justify-center font-black mx-auto shadow-md">3</div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white">Baca Review</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-450 leading-relaxed max-w-[200px] mx-auto">Baca ringkasan AI untuk kesimpulan cepat dari ratusan mahasiswa lain.</p>
                </div>
                <!-- Step 4 -->
                <div class="text-center space-y-3">
                    <div class="h-12 w-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-black mx-auto shadow-md">4</div>
                    <h3 class="text-xs font-bold text-slate-900 dark:text-white">Ambil Keputusan</h3>
                    <p class="text-[11px] text-slate-500 dark:text-slate-450 leading-relaxed max-w-[200px] mx-auto">Rencanakan semester KRS Anda dengan keyakinan penuh.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimoni" class="pt-20 pb-32 bg-white dark:bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="text-center max-w-xl mx-auto space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Kisah Sukses</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Apa Kata Mahasiswa <span class="text-slate-900 dark:text-white bg-slate-900 dark:bg-white text-white dark:text-slate-900 px-2 py-0.5 rounded-lg">Indonesia</span>?</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-slate-50 dark:bg-slate-850 p-6 rounded-3xl border border-slate-100 dark:border-slate-800">
                    <p class="text-xs text-slate-655 dark:text-slate-350 leading-relaxed italic">
                        "SpillDosen AI menyelamatkan nilai IPK saya semester ini. Dengan AI Summary, saya langsung tahu dosen mana yang sangat objektif memberikan nilai dan dosen mana yang banyak memberi tugas."
                    </p>
                    <div class="flex items-center space-x-3 mt-6">
                        <div class="h-8 w-8 rounded-full bg-primary-100 font-extrabold text-xs text-primary-600 flex items-center justify-center">R</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Rizky Amanda</h4>
                            <p class="text-[9px] text-slate-400">Teknik Informatika, Institut Teknologi</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 2 -->
                <div class="bg-slate-50 dark:bg-slate-850 p-6 rounded-3xl border border-slate-100 dark:border-slate-800">
                    <p class="text-xs text-slate-655 dark:text-slate-350 leading-relaxed italic">
                        "Fitur Semester Planner sangat berguna! Saya bisa mencocokkan dosen dengan waktu dan mata kuliah lain secara rapi sebelum KRS dibuka oleh pihak kampus."
                    </p>
                    <div class="flex items-center space-x-3 mt-6">
                        <div class="h-8 w-8 rounded-full bg-indigo-100 font-extrabold text-xs text-indigo-600 flex items-center justify-center">N</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Nadia Safira</h4>
                            <p class="text-[9px] text-slate-400">Manajemen, Universitas Indonesia</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 3 -->
                <div class="bg-slate-50 dark:bg-slate-850 p-6 rounded-3xl border border-slate-100 dark:border-slate-800">
                    <p class="text-xs text-slate-655 dark:text-slate-350 leading-relaxed italic">
                        "Awalnya saya takut review saya bocor, tapi ternyata sistem keamanan anonimitas di platform ini sangat luar biasa. Data saya terjamin 100% aman dan dirahasiakan."
                    </p>
                    <div class="flex items-center space-x-3 mt-6">
                        <div class="h-8 w-8 rounded-full bg-primary-100 font-extrabold text-xs text-primary-600 flex items-center justify-center">F</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Fajar Hidayat</h4>
                            <p class="text-[9px] text-slate-400">Hubungan Internasional, Univ Padjadjaran</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ SECTION -->
    <section id="faq" class="pt-32 pb-24 bg-slate-50 dark:bg-slate-950">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="text-center mb-14 space-y-3">
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Pertanyaan Umum</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white">Frequently Asked Questions</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 max-w-md mx-auto">Temukan jawaban atas pertanyaan paling sering ditanyakan seputar SpillDosen AI.</p>
            </div>

            <!-- Accordion -->
            <div class="divide-y divide-slate-150 dark:divide-slate-800 border border-slate-150 dark:border-slate-800 rounded-2xl overflow-hidden bg-white dark:bg-slate-900 shadow-sm">

                <!-- Item 1 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apa itu SpillDosen AI?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            SpillDosen AI adalah platform digital independen yang membantu mahasiswa Indonesia berbagi ulasan jujur tentang cara mengajar dosen, serta memanfaatkan teknologi AI untuk meringkas review panjang menjadi insight yang mudah dipahami — sehingga kamu bisa membuat keputusan KRS yang lebih cerdas.
                        </p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apakah review bersifat anonim?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Ya! Privasi mahasiswa adalah prioritas kami. Kamu dapat mengaktifkan <strong class="text-slate-700 dark:text-slate-300">Anonymous Mode</strong> saat menulis review — nama, NIM, dan jurusan tidak akan ditampilkan kepada siapapun termasuk pihak kampus atau dosen yang bersangkutan.
                        </p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana AI Summary bekerja?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            AI kami mengumpulkan seluruh ulasan untuk satu dosen, lalu memproses teksnya menggunakan model bahasa besar (LLM) untuk mengidentifikasi <strong class="text-slate-700 dark:text-slate-300">kelebihan</strong>, <strong class="text-slate-700 dark:text-slate-300">kekurangan</strong>, dan <strong class="text-slate-700 dark:text-slate-300">gaya mengajar</strong> secara ringkas — dalam hitungan detik.
                        </p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana menjaga keamanan data saya?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Platform kami menggunakan enkripsi modern dan memproses review secara independen. Data pribadimu <strong class="text-slate-700 dark:text-slate-300">tidak akan pernah dibagikan</strong> kepada pihak kampus, dosen, maupun pihak ketiga manapun tanpa persetujuanmu.
                        </p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apakah SpillDosen AI gratis digunakan?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Ya, fitur utama SpillDosen AI <strong class="text-slate-700 dark:text-slate-300">sepenuhnya gratis</strong> untuk semua mahasiswa. Cukup daftar dengan email kampus dan mulai eksplorasi database dosen, baca ulasan, serta tulis review pengalamanmu.
                        </p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana jika saya menemukan review palsu?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Gunakan tombol <strong class="text-slate-700 dark:text-slate-300">Laporkan</strong> yang tersedia di setiap review, atau kunjungi halaman <a href="{{ route('kebijakan.lapor') }}" class="text-primary-600 dark:text-primary-400 underline font-medium">Lapor Penyalahgunaan</a>. Tim moderasi kami akan meninjau dalam 1×24 jam hari kerja.
                        </p>
                    </div>
                </div>

            </div><!-- end accordion -->
        </div>

        <!-- FAQ JavaScript (no Alpine plugin needed) -->
        <script>
        function toggleFaq(btn) {
            const item = btn.closest('.faq-item');
            const answer = item.querySelector('.faq-answer');
            const chevron = btn.querySelector('.faq-chevron');
            const icon = btn.querySelector('.faq-icon');
            const question = btn.querySelector('.faq-question');
            const isOpen = answer.style.maxHeight !== '0px' && answer.style.maxHeight !== '';

            // Close all other items first
            document.querySelectorAll('.faq-item').forEach(function(el) {
                const a = el.querySelector('.faq-answer');
                const c = el.querySelector('.faq-chevron');
                const ic = el.querySelector('.faq-icon');
                const q = el.querySelector('.faq-question');
                const b = el.querySelector('.faq-btn');
                a.style.maxHeight = '0px';
                c.style.transform = 'rotate(0deg)';
                c.style.color = '';
                ic.style.backgroundColor = '';
                ic.style.color = '';
                q.style.color = '';
                b.style.backgroundColor = '';
                b.style.color = '';
            });

            // Open clicked item if it was closed
            if (!isOpen) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                chevron.style.transform = 'rotate(180deg)';
                chevron.style.color = '#ffffff';
                icon.style.backgroundColor = 'rgba(255,255,255,0.2)';
                btn.style.backgroundColor = '#1e293b';
                btn.style.color = '#ffffff';
                question.style.color = '#ffffff';
            }
        }
        </script>
    </section>


    <!-- CALL TO ACTION -->
    <section class="py-24 bg-white dark:bg-slate-900 relative">
        <div class="absolute inset-0 bg-radial-gradient(ellipse_at_center,rgba(99,102,241,0.05),transparent)"></div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="bg-gradient-to-r from-primary-600 to-indigo-700 dark:from-primary-750 dark:to-indigo-900 rounded-3xl p-8 sm:p-12 text-center text-white shadow-xl relative overflow-hidden">
                <div class="relative z-10 space-y-6 max-w-2xl mx-auto">
                    <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Siap Memilih Dosen Terbaik?</h2>
                    <p class="text-xs sm:text-sm text-primary-100 max-w-lg mx-auto leading-relaxed">
                        Bergabunglah secara gratis dengan ribuan mahasiswa Indonesia lainnya dan kelola KRS semester Anda dengan cerdas dan matang.
                    </p>
                    <div class="pt-4">
                        <a href="/register" class="inline-block px-8 py-4 bg-white hover:bg-slate-50 text-slate-900 text-xs font-black rounded-xl shadow-lg transition-all duration-200 transform hover:-translate-y-0.5">
                            Daftar Gratis Sekarang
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
