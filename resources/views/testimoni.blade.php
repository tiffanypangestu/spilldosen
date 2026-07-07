@extends('layouts.public')

@section('title', 'Testimoni & Review Mahasiswa - SpillDosen AI')
@section('description', 'Ulasan jujur, kesan mahasiswa, dan ulasan akademik terbaru yang dibagikan secara aman dan anonim.')

@section('content')
    <!-- HERO TITLE -->
    <div class="relative pt-32 pb-12 overflow-hidden bg-radial-gradient">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-500/10 blur-[120px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest bg-primary-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-full">Kisah Sukses</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">
                Suara <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">Mahasiswa Indonesia</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                Bagaimana SpillDosen AI menolong IPK semester dan merancang KRS ribuan mahasiswa dari berbagai perguruan tinggi secara aman dan anonim.
            </p>
        </div>
    </div>

    <!-- TESTIMONIALS SECTION -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">
            
            <!-- Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-200/60 dark:border-slate-800 flex flex-col justify-between h-72 shadow-xs">
                    <p class="text-xs text-slate-600 dark:text-slate-350 leading-relaxed italic">
                        "SpillDosen AI menyelamatkan nilai IPK saya semester ini. Dengan AI Summary, saya langsung tahu dosen mana yang sangat objektif memberikan nilai dan dosen mana yang banyak memberi tugas."
                    </p>
                    <div class="flex items-center space-x-4 mt-6">
                        <div class="h-10 w-10 rounded-full bg-primary-100 dark:bg-slate-800 font-extrabold text-xs text-primary-600 dark:text-primary-400 flex items-center justify-center">R</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Rizky Amanda</h4>
                            <p class="text-[9px] text-slate-400 font-semibold">Teknik Informatika, Institut Teknologi</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 2 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-200/60 dark:border-slate-800 flex flex-col justify-between h-72 shadow-xs">
                    <p class="text-xs text-slate-600 dark:text-slate-350 leading-relaxed italic">
                        "Fitur Semester Planner sangat berguna! Saya bisa mencocokkan dosen dengan waktu dan mata kuliah lain secara rapi sebelum KRS dibuka oleh pihak kampus."
                    </p>
                    <div class="flex items-center space-x-4 mt-6">
                        <div class="h-10 w-10 rounded-full bg-indigo-100 dark:bg-slate-800 font-extrabold text-xs text-indigo-600 dark:text-indigo-400 flex items-center justify-center">N</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Nadia Safira</h4>
                            <p class="text-[9px] text-slate-400 font-semibold">Manajemen, Universitas Indonesia</p>
                        </div>
                    </div>
                </div>
                <!-- Testimonial 3 -->
                <div class="bg-slate-50 dark:bg-slate-900 p-8 rounded-3xl border border-slate-200/60 dark:border-slate-800 flex flex-col justify-between h-72 shadow-xs">
                    <p class="text-xs text-slate-600 dark:text-slate-350 leading-relaxed italic">
                        "Awalnya saya takut review saya bocor, tapi ternyata sistem keamanan anonimitas di platform ini sangat luar biasa. Data saya terjamin 100% aman dan dirahasiakan."
                    </p>
                    <div class="flex items-center space-x-4 mt-6">
                        <div class="h-10 w-10 rounded-full bg-primary-100 dark:bg-slate-800 font-extrabold text-xs text-primary-600 dark:text-primary-400 flex items-center justify-center">F</div>
                        <div>
                            <h4 class="text-xs font-bold text-slate-900 dark:text-white">Fajar Hidayat</h4>
                            <p class="text-[9px] text-slate-400 font-semibold">Hubungan Internasional, Univ Padjadjaran</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- LATEST REVIEWS SUB-SECTION -->
            <div class="space-y-10 pt-10 border-t border-slate-100 dark:border-slate-800">
                <div class="text-center space-y-3">
                    <span class="text-[10px] font-bold text-indigo-650 dark:text-indigo-400 uppercase tracking-widest">Umpan Balik Live</span>
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900 dark:text-white">Review Dosen Paling Baru</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @forelse($latestReviews as $review)
                        <div class="bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-6 flex flex-col justify-between h-64 relative shadow-xs hover:shadow-md transition-shadow">
                            <div>
                                <!-- User Profile -->
                                <div class="flex items-center space-x-3 mb-4">
                                    <div class="h-9 w-9 rounded-xl bg-slate-200 dark:bg-slate-800 flex items-center justify-center font-bold text-slate-600 dark:text-slate-400 text-xs">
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
                            <p class="text-xs text-slate-450">Belum ada review dosen terbaru.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>
@endsection
