@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Tambah Review</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Berikan ulasan lengkap untuk dosen dan mata kuliah yang sudah kamu ambil.
                    </p>
                </div>
                <a href="{{ route('mahasiswa.review.index') }}"
                    class="inline-flex items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 px-4 py-3 text-sm font-semibold hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                    Kembali ke Review Saya
                </a>
            </div>
        </div>

        <form action="{{ route('mahasiswa.review.store') }}" method="POST"
            class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6 space-y-6">
            @csrf

            <div class="grid gap-4 lg:grid-cols-2">
                <x-forms.select name="dosen_id" label="Dosen" required :options="$dosenOptions->pluck('nama', 'id')->toArray()" placeholder="Pilih dosen" />
                <x-forms.select name="mata_kuliah_id" label="Mata Kuliah" required :options="$courseOptions->pluck('nama', 'id')->toArray()"
                    placeholder="Pilih mata kuliah" />
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <x-forms.input name="semester" label="Semester" required placeholder="Contoh: Genap" />
                <x-forms.input name="tahun_ajaran" label="Tahun Ajaran" required placeholder="Contoh: 2025/2026" />
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <x-forms.select name="kualitas_mengajar" label="Kualitas Mengajar" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]"
                    placeholder="Pilih nilai" />
                <x-forms.select name="tingkat_kesulitan" label="Tingkat Kesulitan" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]"
                    placeholder="Pilih nilai" />
                <x-forms.select name="beban_tugas" label="Beban Tugas" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]"
                    placeholder="Pilih nilai" />
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <x-forms.select name="absensi" label="Absensi" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]" placeholder="Pilih nilai" />
                <x-forms.select name="komunikasi" label="Komunikasi" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]" placeholder="Pilih nilai" />
                <x-forms.select name="tingkat_kesulitan_ujian" label="Kesulitan Ujian" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]"
                    placeholder="Pilih nilai" />
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <x-forms.select name="keramahan" label="Keramahan" required :options="[1 => 1, 2 => 2, 3 => 3, 4 => 4, 5 => 5]" placeholder="Pilih nilai" />
                <x-forms.input name="penilaian_nilai" label="Penilaian Nilai" placeholder="Contoh: A atau B+" />
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <x-forms.input name="judul" label="Judul Review" required placeholder="Contoh: Dosen sangat membantu" />
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <label class="text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                            Rekomendasi
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                            <input type="checkbox" name="rekomendasi" value="1"
                                class="h-4 w-4 rounded border-slate-300 bg-white text-primary-600 focus:ring-primary-500" />
                            Rekomendasikan dosen ini
                        </label>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300">
                        <input type="checkbox" name="anonim" value="1"
                            class="h-4 w-4 rounded border-slate-300 bg-white text-primary-600 focus:ring-primary-500" />
                        Tampilkan sebagai anonim
                    </label>
                </div>
            </div>

            <div class="grid gap-4">
                <x-forms.textarea name="isi_review" label="Isi Review" required rows="5"
                    placeholder="Ceritakan pengalamanmu dengan dosen dan mata kuliah ini" />
            </div>

            <div class="grid gap-4 lg:grid-cols-3">
                <x-forms.textarea name="kelebihan" label="Kelebihan" rows="4" placeholder="Apa yang paling baik?" />
                <x-forms.textarea name="kekurangan" label="Kekurangan" rows="4"
                    placeholder="Apa yang bisa diperbaiki?" />
                <x-forms.textarea name="tips" label="Tips" rows="4"
                    placeholder="Tips untuk mahasiswa selanjutnya" />
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="text-sm text-slate-500 dark:text-slate-400">
                    Pastikan informasi review sudah lengkap sebelum mengirim.
                </div>
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-primary-600 px-5 py-3 text-sm font-semibold text-white hover:bg-primary-700 transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500">
                    Kirim Review
                </button>
            </div>
        </form>
    </div>
@endsection
