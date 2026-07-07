@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Review Saya</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Lihat semua ulasan yang sudah kamu tulis pada dosen dan mata kuliah.
                    </p>
                </div>
                <a href="{{ route('mahasiswa.review.create') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-4 py-3 text-sm font-semibold text-white hover:bg-primary-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500">
                    Tambah Review
                </a>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if ($reviews->count())
                <div class="space-y-4">
                    @foreach ($reviews as $review)
                        <div
                            class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-400">
                                        {{ $review->created_at->isoFormat('D MMM YYYY') }}</p>
                                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $review->judul }}</h2>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Dosen:
                                        {{ $review->dosen->nama ?? 'Dosen' }} | Mata Kuliah:
                                        {{ $review->mataKuliah->nama ?? 'Mata Kuliah' }}</p>
                                </div>
                                <div class="text-right">
                                    <span
                                        class="inline-flex items-center rounded-full bg-primary-50 text-primary-700 px-3 py-1 text-xs font-semibold">Rating
                                        {{ number_format($review->kualitas_mengajar, 1) }}</span>
                                </div>
                            </div>
                            <div class="mt-4 grid gap-3 sm:grid-cols-3 text-xs text-slate-500 dark:text-slate-400">
                                <div
                                    class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">Kesulitan</span>
                                    <p>{{ $review->tingkat_kesulitan }}/5</p>
                                </div>
                                <div
                                    class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">Tugas</span>
                                    <p>{{ $review->beban_tugas ?? 'N/A' }}</p>
                                </div>
                                <div
                                    class="rounded-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-3">
                                    <span class="font-semibold text-slate-700 dark:text-slate-200">Absensi</span>
                                    <p>{{ $review->absensi ?? 'N/A' }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <p class="text-sm text-slate-700 dark:text-slate-300 leading-relaxed line-clamp-3">
                                    {{ $review->isi_review }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $reviews->links('components.pagination.pagination') }}
                </div>
            @else
                <div class="py-12 text-center text-slate-500 dark:text-slate-400">
                    <x-empty-state icon="review" title="Belum Ada Ulasan"
                        description="Anda belum pernah memberikan penilaian ulasan pada dosen mana pun." />
                </div>
            @endif
        </div>
    </div>
@endsection
