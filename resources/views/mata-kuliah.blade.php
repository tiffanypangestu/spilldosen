@extends('layouts.public')

@section('title', 'Mata Kuliah Pilihan - SpillDosen AI')
@section('description', 'Informasi kurikulum dan mata kuliah terpopuler yang paling banyak ditelusuri dan direview oleh mahasiswa.')

@section('content')
    <!-- HERO TITLE -->
    <div class="relative pt-32 pb-12 overflow-hidden bg-radial-gradient">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-500/10 blur-[120px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest bg-primary-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-full">Kurikulum Teratas</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">
                Mata Kuliah <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">Paling Direview</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                Jelajahi mata kuliah dari berbagai program studi dengan jumlah interaksi ulasan KRS tertinggi dari rekan-rekan mahasiswa.
            </p>
        </div>
    </div>

    <!-- MATA KULIAH GRID SECTION -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($popularCourses as $mk)
                    <div class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 flex flex-col justify-between h-56 shadow-xs transition-all duration-300 transform hover:-translate-y-1 hover:shadow-md">
                        <div>
                            <span class="px-2.5 py-1 text-[9px] bg-primary-50 dark:bg-slate-800 text-primary-700 dark:text-primary-400 rounded-xl font-bold uppercase tracking-wider">
                                SKS: {{ $mk->sks }} &middot; Sem: {{ $mk->semester }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white mt-4 line-clamp-2 leading-relaxed">{{ $mk->nama }}</h3>
                            <p class="text-[10px] text-slate-450 mt-1 line-clamp-1 font-semibold uppercase tracking-wider">{{ $mk->jurusan->nama ?? 'Program Studi' }}</p>
                        </div>
                        <div class="pt-4 border-t border-slate-200/50 dark:border-slate-800 flex items-center justify-between text-xs text-slate-500">
                            <span class="font-medium">{{ $mk->reviews_count }} Ulasan</span>
                            <a href="/login" class="font-extrabold text-primary-600 dark:text-primary-400 hover:underline">Detail &rarr;</a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <p class="text-sm text-slate-400">Belum ada data mata kuliah pilihan saat ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
