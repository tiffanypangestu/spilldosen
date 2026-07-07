@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Bookmark</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Koleksi referensi favorit Anda: dosen, mata kuliah, dan topik diskusi yang sudah disimpan.
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if ($bookmarks->count())
                <div class="grid gap-4">
                    @foreach ($bookmarks as $bookmark)
                        <div
                            class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                            @if ($bookmark->dosen)
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Dosen</p>
                                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                            {{ $bookmark->dosen->nama }}</h2>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $bookmark->dosen->instansi ?? 'Dosen terverifikasi' }}</p>
                                    </div>
                                    <a href="#"
                                        class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-4 py-2 text-xs font-semibold text-white hover:bg-primary-700 transition-colors">Lihat
                                        Dosen</a>
                                </div>
                            @elseif ($bookmark->mataKuliah)
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Mata Kuliah</p>
                                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                            {{ $bookmark->mataKuliah->nama }}</h2>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ $bookmark->mataKuliah->kode ?? 'Kode tidak tersedia' }}</p>
                                    </div>
                                    <a href="#"
                                        class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-4 py-2 text-xs font-semibold text-white hover:bg-primary-700 transition-colors">Lihat
                                        Mata Kuliah</a>
                                </div>
                            @elseif ($bookmark->diskusi)
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <div>
                                        <p class="text-xs uppercase tracking-[0.18em] text-slate-400">Diskusi</p>
                                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                            {{ $bookmark->diskusi->judul }}</h2>
                                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                                            {{ \Illuminate\Support\Str::limit($bookmark->diskusi->isi, 120) }}</p>
                                    </div>
                                    <a href="#"
                                        class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-4 py-2 text-xs font-semibold text-white hover:bg-primary-700 transition-colors">Lihat
                                        Diskusi</a>
                                </div>
                            @else
                                <div class="text-sm text-slate-500 dark:text-slate-400">
                                    Bookmark tidak valid atau telah dihapus.
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $bookmarks->links('components.pagination.pagination') }}
                </div>
            @else
                <div class="py-12 text-center text-slate-500 dark:text-slate-400">
                    <x-empty-state icon="bookmark" title="Bookmark Kosong"
                        description="Anda belum menyimpan dosen, mata kuliah, atau diskusi apa pun." />
                </div>
            @endif
        </div>
    </div>
@endsection
