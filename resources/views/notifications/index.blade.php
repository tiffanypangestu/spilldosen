@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Notifikasi</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Semua notifikasi masuk Anda akan tampil di sini.
                    </p>
                </div>
                <form action="{{ route('notifications.markAllRead') }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="rounded-2xl bg-primary-600 px-4 py-2 text-sm font-semibold text-white hover:bg-primary-700">
                        Tandai semua dibaca
                    </button>
                </form>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if ($notifications->count())
                <div class="space-y-4">
                    @foreach ($notifications as $notification)
                        <a href="{{ route('notifications.show', $notification) }}"
                            class="block rounded-3xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 p-4 transition hover:bg-slate-100 dark:hover:bg-slate-800">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-900 dark:text-white">
                                        {{ $notification->judul }}</p>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $notification->pesan }}
                                    </p>
                                </div>
                                @if (!$notification->sudah_dibaca)
                                    <span
                                        class="rounded-full bg-rose-100 px-2 py-1 text-[10px] font-semibold text-rose-700 dark:bg-rose-950/30 dark:text-rose-300">Baru</span>
                                @endif
                            </div>
                            <p class="mt-3 text-[10px] text-slate-400 dark:text-slate-500">
                                {{ $notification->created_at->diffForHumans() }}</p>
                        </a>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $notifications->links('components.pagination.pagination') }}
                </div>
            @else
                <div class="py-16 text-center text-slate-500 dark:text-slate-400">
                    <x-empty-state icon="notification" title="Tidak ada notifikasi"
                        description="Belum ada pemberitahuan baru untuk akun Anda." />
                </div>
            @endif
        </div>
    </div>
@endsection
