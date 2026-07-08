@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Mata Kuliah</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Temukan mata kuliah populer, lihat jumlah ulasan, dan pilih mata kuliah yang paling relevan untuk
                        rencana akademikmu.
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
            <div class="xl:col-span-2 space-y-6">
                <div
                    class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">Daftar Mata Kuliah Terpopuler</h2>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Lihat mata kuliah dengan review terbanyak
                                dari mahasiswa.</p>
                        </div>
                    </div>

                    <form action="{{ route('mahasiswa.mata-kuliah') }}" method="GET" class="mb-6 grid gap-3">
                        <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto] gap-3">
                            <div class="grid gap-3 sm:grid-cols-3">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 mb-2">
                                        Universitas
                                    </label>
                                    <select name="universitas" onchange="this.form.submit()"
                                        class="w-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        <option value="">Semua Universitas</option>
                                        @foreach ($universities as $univ)
                                            <option value="{{ $univ }}"
                                                {{ request('universitas') == $univ ? 'selected' : '' }}>
                                                {{ $univ }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 mb-2">
                                        Cari Mata Kuliah
                                    </label>
                                    <input type="text" name="q" value="{{ request('q') }}"
                                        placeholder="Masukkan nama atau kode mata kuliah"
                                        class="w-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500" />
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 dark:text-slate-400 mb-2">
                                        Jurusan
                                    </label>
                                    <select name="jurusan_id"
                                        class="w-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        <option value="">Semua Jurusan</option>
                                        @foreach ($jurusanOptions as $jurusan)
                                            <option value="{{ $jurusan->id }}"
                                                {{ request('jurusan_id') == $jurusan->id ? 'selected' : '' }}>
                                                {{ $jurusan->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid gap-3 sm:grid-cols-2">
                                <div>
                                    <label
                                        class="block text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 dark:text-slate-400 mb-2">
                                        Semester
                                    </label>
                                    <select name="semester"
                                        class="w-full rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-900 dark:text-slate-100 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        <option value="">Semua Semester</option>
                                        @foreach (range(1, 8) as $semester)
                                            <option value="{{ $semester }}"
                                                {{ request('semester') == $semester ? 'selected' : '' }}>
                                                Semester {{ $semester }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex items-end gap-3">
                                    <button type="submit"
                                        class="inline-flex items-center justify-center rounded-2xl bg-primary-600 text-white px-5 py-3 text-sm font-semibold transition hover:bg-primary-700 w-full">
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if (request()->hasAny(['q', 'universitas', 'jurusan_id', 'semester']))
                            <div class="mt-3 lg:mt-0">
                                <a href="{{ route('mahasiswa.mata-kuliah') }}"
                                    class="inline-flex items-center justify-center rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-700 dark:text-slate-100 px-4 py-3 text-sm font-semibold transition hover:bg-slate-100 dark:hover:bg-slate-700 w-full">
                                    Reset Filter
                                </a>
                            </div>
                        @endif
                    </form>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($courses as $course)
                            <div
                                class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <span
                                            class="text-xs font-semibold uppercase tracking-[0.18em] text-primary-600 dark:text-primary-400">SKS
                                            {{ $course->sks }}</span>
                                        <span class="text-xs text-slate-500 dark:text-slate-400">Sem
                                            {{ $course->semester }}</span>
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug">
                                        {{ $course->nama }}</h3>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 uppercase tracking-[0.18em]">
                                        {{ $course->jurusan->nama ?? 'Program Studi Tidak Diketahui' }}</p>
                                    <div
                                        class="mt-4 flex items-center justify-between text-sm text-slate-600 dark:text-slate-300">
                                        <span>{{ $course->reviews_count }} Ulasan</span>
                                        <a href="#"
                                            class="font-semibold text-primary-600 dark:text-primary-400 hover:underline">Lihat
                                            detail</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full py-10 text-center text-slate-500 dark:text-slate-400">
                                Belum ada data mata kuliah tersedia saat ini.
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-6">
                        {{ $courses->links('components.pagination.pagination') }}
                    </div>
                </div>
            </div>

            <aside class="space-y-6">
                <div
                    class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-[0.18em]">Info Singkat
                    </h2>
                    <p class="mt-3 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                        Gunakan halaman ini untuk menemukan mata kuliah yang paling banyak direview oleh mahasiswa lain dan
                        mempersiapkan pilihan KRS.
                    </p>
                </div>
                <div
                    class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
                    <h2 class="text-sm font-bold text-slate-900 dark:text-white uppercase tracking-[0.18em]">Tips Pilih Mata
                        Kuliah</h2>
                    <ul class="mt-3 space-y-3 text-sm text-slate-500 dark:text-slate-400">
                        <li class="flex items-start gap-2"><span
                                class="mt-1 text-primary-600 dark:text-primary-400">•</span> Pilih mata kuliah dengan review
                            tinggi untuk mengukur popularitas.</li>
                        <li class="flex items-start gap-2"><span
                                class="mt-1 text-primary-600 dark:text-primary-400">•</span> Perhatikan dosen pengampu dan
                            relevansi dengan jurusanmu.</li>
                        <li class="flex items-start gap-2"><span
                                class="mt-1 text-primary-600 dark:text-primary-400">•</span> Cek beban SKS dan semester
                            sebelum menetapkan pilihan.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
