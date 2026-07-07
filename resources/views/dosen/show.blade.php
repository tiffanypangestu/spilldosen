@extends('layouts.public')

@section('title', $dosen->nama . ' - Profil Dosen')
@section('description',
    'Profil dosen ' .
    $dosen->nama .
    ' dari ' .
    ($dosen->fakultas->nama ?? 'Fakultas') .
    ', dengan
    ringkasan ulasan mahasiswa terbaru.')

@section('content')
    <div class="relative overflow-hidden py-24"
        style="background-image: radial-gradient(circle at top left, rgba(59,130,246,0.14), transparent 28%), radial-gradient(circle at bottom right, rgba(168,85,247,0.14), transparent 30%);">
        <div class="absolute inset-x-0 top-0 h-72 bg-linear-to-b from-white/80 to-transparent"></div>
        <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-4xl bg-white/95 border border-slate-200 shadow-2xl backdrop-blur-xl">
                <div class="grid gap-6 lg:grid-cols-[1.6fr_0.9fr] p-8 lg:p-10">
                    <div class="space-y-8">
                        <div class="flex flex-col gap-6 xl:flex-row xl:items-center xl:justify-between">
                            <div class="flex items-center gap-5">
                                <div
                                    class="flex h-24 w-24 items-center justify-center rounded-[28px] bg-primary-500 text-3xl font-black text-white shadow-lg shadow-primary-500/30">
                                    {{ strtoupper(substr($dosen->nama, 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs uppercase tracking-[0.35em] text-primary-700">Profil Dosen</p>
                                    <h1 class="mt-3 text-4xl font-black tracking-tight text-slate-900 sm:text-5xl">
                                        {{ $dosen->nama }}</h1>
                                    <p class="mt-3 text-sm text-slate-600">
                                        {{ $dosen->gelar ?? '-' }}{{ $dosen->jabatan ? ' • ' . $dosen->jabatan : '' }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $dosen->fakultas->nama ?? 'Fakultas' }} ·
                                        {{ $dosen->jurusan->nama ?? 'Jurusan' }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-3">
                                <div class="rounded-3xl bg-slate-50 p-4 text-center ring-1 ring-slate-200">
                                    <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Ulasan</p>
                                    <p class="mt-3 text-2xl font-black text-slate-900">{{ $dosen->reviews_count }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-4 text-center ring-1 ring-slate-200">
                                    <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Rating</p>
                                    <p class="mt-3 text-2xl font-black text-amber-500">
                                        {{ number_format($dosen->reviews_avg_kualitas_mengajar ?: 0, 1) }}</p>
                                </div>
                                <div class="rounded-3xl bg-slate-50 p-4 text-center ring-1 ring-slate-200">
                                    <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Status</p>
                                    <p class="mt-3 text-2xl font-black text-slate-900">
                                        {{ ucfirst($dosen->status ?? 'aktif') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                            <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Jurusan</p>
                                <p class="mt-3 text-sm font-semibold text-slate-900">{{ $dosen->jurusan->nama ?? '-' }}</p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Fakultas</p>
                                <p class="mt-3 text-sm font-semibold text-slate-900">{{ $dosen->fakultas->nama ?? '-' }}
                                </p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Keahlian</p>
                                <p class="mt-3 text-sm font-semibold text-slate-900">{{ $dosen->bidang_keahlian ?? '-' }}
                                </p>
                            </div>
                            <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Mata Kuliah</p>
                                <p class="mt-3 text-sm font-semibold text-slate-900">
                                    {{ $dosen->mataKuliahs->pluck('nama')->implode(', ') ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <aside class="rounded-[28px] bg-slate-50 p-6 text-slate-900 shadow-xl ring-1 ring-slate-200">
                        <div class="space-y-6">
                            <div>
                                <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Ringkasan Cepat</p>
                                <h2 class="mt-3 text-2xl font-black text-slate-900">Profil Dosen</h2>
                            </div>
                            <div class="space-y-4 rounded-3xl bg-white p-4 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Status</p>
                                <p class="mt-2 text-sm font-semibold text-slate-900">
                                    {{ ucfirst($dosen->status ?? 'aktif') }}</p>
                            </div>
                            <div class="space-y-4 rounded-3xl bg-white p-4 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Paling Sering Diampu</p>
                                <p class="mt-2 text-sm leading-6 text-slate-700">
                                    {{ $dosen->mataKuliahs->pluck('nama')->implode(', ') ?: '-' }}</p>
                            </div>
                            <div class="space-y-4 rounded-3xl bg-white p-4 ring-1 ring-slate-200">
                                <p class="text-[11px] uppercase tracking-[0.3em] text-slate-400">Pengalaman Mengajar</p>
                                <p class="mt-2 text-sm leading-6 text-slate-700">
                                    {{ $dosen->pengalaman_mengajar ?? 'Tidak tersedia' }}</p>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pb-16">
        <div class="grid gap-8 lg:grid-cols-[1.7fr_0.9fr]">
            <main class="space-y-8">
                <section class="rounded-4xl bg-white p-8 shadow-xl ring-1 ring-slate-200">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Bio Singkat</p>
                            <h2 class="mt-2 text-2xl font-black text-slate-900">Tentang Dosen</h2>
                        </div>
                        <a href="{{ route('public.dosen.index') }}"
                            class="inline-flex items-center gap-2 rounded-full border border-primary-600 bg-primary-50 px-4 py-2 text-sm font-semibold text-primary-700 transition hover:bg-primary-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                            </svg>
                            Kembali ke daftar
                        </a>
                    </div>

                    <p class="mt-6 text-sm leading-relaxed text-slate-600">
                        {{ $dosen->biografi ?? 'Belum ada biografi untuk dosen ini.' }}</p>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2">
                        <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                            <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Ruang Kerja</p>
                            <p class="mt-3 text-sm font-semibold text-slate-900">{{ $dosen->ruang_kerja ?? '-' }}</p>
                        </div>
                        <div class="rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                            <p class="text-xs uppercase tracking-[0.35em] text-slate-400">Jam Konsultasi</p>
                            <p class="mt-3 text-sm font-semibold text-slate-900">{{ $dosen->jam_konsultasi ?? '-' }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-4xl bg-white p-8 shadow-xl ring-1 ring-slate-200">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.35em] text-slate-500">Ulasan Mahasiswa</p>
                            <h2 class="mt-2 text-2xl font-black text-slate-900">Kesan & Catatan</h2>
                        </div>
                        <span
                            class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">{{ $reviews->count() }}
                            terbaru</span>
                    </div>

                    @if ($reviews->count())
                        <div class="mt-8 space-y-5">
                            @foreach ($reviews as $review)
                                <article
                                    class="rounded-[28px] border border-slate-200 bg-slate-50 p-6 shadow-sm transition-transform duration-200 hover:-translate-y-1">
                                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                        <div class="space-y-2">
                                            <h3 class="text-lg font-bold text-slate-900">
                                                {{ $review->judul ?? 'Review tanpa judul' }}</h3>
                                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">
                                                {{ $review->mataKuliah->nama ?? 'Mata Kuliah tidak tersedia' }}</p>
                                        </div>
                                        <div
                                            class="inline-flex items-center gap-2 rounded-full bg-white px-3 py-2 text-xs font-semibold text-slate-700 ring-1 ring-slate-200">
                                            <span class="text-amber-500">★
                                                {{ number_format($review->kualitas_mengajar ?? 0, 1) }}</span>
                                            <span>{{ $review->rekomendasi ? 'Rekomendasi' : 'Tidak direkomendasikan' }}</span>
                                        </div>
                                    </div>

                                    <p class="mt-4 text-sm leading-relaxed text-slate-600">
                                        {{ \Illuminate\Support\Str::limit($review->isi_review ?? '-', 320) }}</p>

                                    <div class="mt-5 grid gap-2 sm:grid-cols-2 lg:grid-cols-4 text-[11px] text-slate-500">
                                        <span class="rounded-full bg-white px-3 py-2 ring-1 ring-slate-200">Nilai:
                                            {{ $review->penilaian_nilai ?? '-' }}</span>
                                        <span class="rounded-full bg-white px-3 py-2 ring-1 ring-slate-200">Keramahan:
                                            {{ $review->keramahan ?? '-' }}</span>
                                        <span class="rounded-full bg-white px-3 py-2 ring-1 ring-slate-200">Komunikasi:
                                            {{ $review->komunikasi ?? '-' }}</span>
                                        <span class="rounded-full bg-white px-3 py-2 ring-1 ring-slate-200">Absen:
                                            {{ $review->absensi ?? '-' }}</span>
                                    </div>

                                    <div
                                        class="mt-5 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-500">
                                        <span>{{ $review->anonim ? 'Mahasiswa Anonim' : $review->user->nama ?? 'Pengguna' }}</span>
                                        <span>{{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[28px] bg-slate-50 p-8 text-center ring-1 ring-slate-200">
                            <p class="text-sm font-semibold text-slate-900">Belum ada ulasan untuk dosen ini.</p>
                            <p class="mt-2 text-xs text-slate-500">Jadilah yang pertama menulis ulasan untuk membantu
                                mahasiswa lain.</p>
                        </div>
                    @endif
                </section>
            </main>

            <aside class="space-y-6">
                <section class="rounded-4xl bg-white p-8 shadow-xl ring-1 ring-slate-200">
                    <h3 class="text-sm uppercase tracking-[0.35em] text-slate-500 font-semibold">Info Kontak</h3>
                    <div class="mt-6 space-y-4 text-sm text-slate-700">
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Email</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $dosen->email ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Website</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $dosen->website ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Ruang Kerja</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $dosen->ruang_kerja ?? '–' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.3em] text-slate-400">Jam Konsultasi</p>
                            <p class="mt-2 font-semibold text-slate-900">{{ $dosen->jam_konsultasi ?? '–' }}</p>
                        </div>
                    </div>
                </section>

                <section class="rounded-4xl bg-slate-50 p-8 ring-1 ring-slate-200">
                    <h3 class="text-sm uppercase tracking-[0.35em] text-slate-500 font-semibold">Mata Kuliah Diampu</h3>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @forelse($dosen->mataKuliahs as $mataKuliah)
                            <span
                                class="rounded-full bg-white px-4 py-2 text-xs font-semibold text-slate-700 shadow-sm">{{ $mataKuliah->nama }}</span>
                        @empty
                            <p class="text-sm text-slate-500">Tidak ada data mata kuliah.</p>
                        @endforelse
                    </div>
                </section>
            </aside>
        </div>
    </div>
@endsection
