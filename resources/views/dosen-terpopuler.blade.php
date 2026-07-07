@extends('layouts.public')

@section('title', 'Dosen Terpopuler - SpillDosen AI')
@section('description', 'Daftar dosen terpopuler pilihan mahasiswa dengan tingkat kepuasan mengajar dan review terbaik.')

@section('content')
    <!-- HERO TITLE -->
    <div class="relative pt-32 pb-12 overflow-hidden bg-radial-gradient">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-indigo-500/10 blur-[120px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest bg-indigo-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-full">Dosen Pilihan</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">
                Dosen Paling <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">Populer</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                Temukan jajaran dosen favorit mahasiswa Indonesia yang diulas tinggi karena objektivitas nilai, materi interaktif, dan cara pengajaran yang asyik.
            </p>
        </div>
    </div>

    <!-- DOSEN GRID SECTION -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($popularLecturers as $dosen)
                    <div class="bg-slate-50 dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-8 flex flex-col justify-between h-72 shadow-xs transition-all duration-300 transform hover:-translate-y-1 hover:shadow-md">
                        <div>
                            <div class="flex items-center space-x-4 mb-5">
                                <div class="h-14 w-14 rounded-2xl bg-indigo-50 dark:bg-slate-800 flex items-center justify-center font-bold text-indigo-650 dark:text-indigo-400 text-lg">
                                    {{ substr($dosen->nama, 0, 2) }}
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900 dark:text-white line-clamp-1 leading-snug">{{ $dosen->nama }}</h3>
                                    <p class="text-[10px] text-slate-400 mt-1 line-clamp-1 font-semibold uppercase tracking-wider">{{ $dosen->jurusan->nama ?? 'Program Studi' }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-2.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 font-medium">Fakultas:</span>
                                    <span class="text-slate-700 dark:text-slate-300 font-semibold text-right line-clamp-1 max-w-[200px]">{{ $dosen->fakultas->nama ?? 'Fakultas' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 font-medium">Rating Kualitas Mengajar:</span>
                                    <span class="font-black text-amber-500">★ {{ number_format($dosen->reviews_avg_kualitas_mengajar ?? 4.5, 1) }} / 5.0</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 font-medium">Total Ulasan Mahasiswa:</span>
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ $dosen->reviews_count }} Ulasan</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-5 border-t border-slate-200/50 dark:border-slate-800">
                            <a href="/login" class="block w-full py-3 text-center text-xs font-bold text-white bg-slate-900 hover:bg-slate-700 rounded-2xl transition-colors">
                                Lihat Profil &amp; Review Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-sm text-slate-400">Belum ada data dosen terpopuler saat ini.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-12 text-center">
                <a href="{{ route('public.dosen.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-indigo-50 hover:bg-indigo-100 dark:bg-slate-900 text-indigo-750 dark:text-indigo-400 text-xs font-bold rounded-2xl transition-colors border border-indigo-100 dark:border-slate-800">
                    🔎 Telusuri Semua Direktori Dosen
                </a>
            </div>
        </div>
    </section>
@endsection
