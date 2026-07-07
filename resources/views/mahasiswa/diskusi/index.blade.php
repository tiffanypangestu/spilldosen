@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <h1 class="text-3xl font-black text-slate-900 dark:text-white">Forum SpillDosen</h1>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 max-w-2xl leading-relaxed">
                        Tempat diskusi untuk mahasiswa membahas dosen, mata kuliah, tugas, strategi kuliah, dan pengalaman
                        belajar.
                        Cari topik, lihat thread terbaru, dan ikuti percakapan yang paling relevan dengan perjalanan
                        akademikmu.
                    </p>
                </div>

                <form action="{{ route('mahasiswa.diskusi.index') }}" method="GET" class="w-full lg:w-96">
                    <div class="flex items-center gap-2">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari topik, dosen, atau kata kunci..."
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-primary-500" />
                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-2xl bg-primary-600 px-5 py-3 text-sm font-semibold text-white hover:bg-primary-700 transition-colors">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Topik</p>
                <h2 class="mt-3 text-xl font-bold text-slate-900 dark:text-white">Diskusi Dosen</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">Pertanyaan dan review pengalaman
                    mengajar dari dosen favorit atau pengampu sulit.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Topik</p>
                <h2 class="mt-3 text-xl font-bold text-slate-900 dark:text-white">Tips Kuliah</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">Bagikan strategi belajar, materi,
                    referensi, dan pengalaman menghadapi tugas atau ujian.</p>
            </div>
            <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                <p class="text-xs uppercase tracking-[0.24em] text-slate-400">Topik</p>
                <h2 class="mt-3 text-xl font-bold text-slate-900 dark:text-white">Rencana Semester</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">Diskusikan rekomendasi mata
                    kuliah, beban SKS, dan pengalaman mengambil kelas tertentu.</p>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if ($diskusis->count())
                <div class="space-y-4">
                    @foreach ($diskusis as $diskusi)
                        <a href="#"
                            class="block rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5 hover:border-primary-300 hover:bg-primary-50/30 transition-colors">
                            <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-4">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span
                                            class="rounded-full bg-slate-200/80 text-slate-700 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] dark:bg-slate-800 dark:text-slate-300">{{ $diskusi->kategori ?? 'Umum' }}</span>
                                        <span
                                            class="text-xs uppercase tracking-[0.2em] text-slate-400">{{ $diskusi->balasans_count }}
                                            balasan</span>
                                    </div>
                                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">{{ $diskusi->judul }}</h2>
                                    <p class="text-sm text-slate-500 dark:text-slate-400">
                                        {{ \Illuminate\Support\Str::limit($diskusi->isi, 140) }}</p>
                                </div>
                                <div class="flex flex-col items-start gap-2 text-right lg:items-end">
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
                                        {{ $diskusi->created_at->isoFormat('D MMM YYYY') }}</p>
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-500 dark:text-slate-400">
                                        {{ $diskusi->user->nama ?? 'Mahasiswa' }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $diskusis->links('components.pagination.pagination') }}
                </div>
            @else
                <div class="py-12 text-center text-slate-500 dark:text-slate-400">
                    <x-empty-state icon="discussion" title="Tidak ada hasil untuk pencarian ini"
                        description="Coba gunakan kata kunci lain atau lihat topik diskusi yang tersedia." />
                </div>
            @endif
        </div>
    </div>
@endsection
