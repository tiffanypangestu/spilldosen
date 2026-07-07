@extends('layouts.mahasiswa')

@section('mahasiswa_content')
    <div class="space-y-6">
        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 dark:text-white">Semester Planner</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-2xl">
                        Kelola rencana mata kuliah dan dosen yang ingin Anda ambil di semester mendatang.
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if (session('success'))
                <div
                    class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('mahasiswa.semester-plan.store') }}" method="POST" class="grid gap-4 xl:grid-cols-2">
                @csrf

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="nama_rencana">Nama
                        Rencana</label>
                    <input id="nama_rencana" name="nama_rencana" value="{{ old('nama_rencana') }}" type="text"
                        placeholder="Rencana Semester 1"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" />
                    @error('nama_rencana')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                        for="semester">Semester</label>
                    <select id="semester" name="semester"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <option value="">Pilih semester</option>
                        @foreach (range(1, 8) as $value)
                            <option value="{{ $value }}" {{ old('semester') == $value ? 'selected' : '' }}>
                                Semester {{ $value }}
                            </option>
                        @endforeach
                    </select>
                    @error('semester')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="tahun_ajaran">Tahun
                        Ajaran</label>
                    <input id="tahun_ajaran" name="tahun_ajaran" value="{{ old('tahun_ajaran') }}" type="text"
                        placeholder="2026/2027"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" />
                    @error('tahun_ajaran')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="mata_kuliah_id">Mata
                        Kuliah</label>
                    <select id="mata_kuliah_id" name="mata_kuliah_id"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <option value="">Pilih mata kuliah</option>
                        @foreach ($courseOptions as $course)
                            <option value="{{ $course->id }}"
                                {{ old('mata_kuliah_id') == $course->id ? 'selected' : '' }}>{{ $course->nama }}
                                ({{ $course->kode }})
                            </option>
                        @endforeach
                    </select>
                    @error('mata_kuliah_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="dosen_id">Dosen</label>
                    <select id="dosen_id" name="dosen_id"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <option value="">Pilih dosen</option>
                        @foreach ($dosenOptions as $dosen)
                            <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
                                {{ $dosen->nama }}</option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300" for="target_nilai">Target
                        Nilai</label>
                    <input id="target_nilai" name="target_nilai" value="{{ old('target_nilai') }}" type="text"
                        placeholder="A / B+"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100" />
                    @error('target_nilai')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300"
                        for="status">Status</label>
                    <select id="status" name="status"
                        class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 shadow-sm outline-none transition focus:border-primary-300 focus:ring-2 focus:ring-primary-200 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100">
                        <option value="planned" {{ old('status') === 'planned' ? 'selected' : '' }}>Direncanakan</option>
                        <option value="taken" {{ old('status') === 'taken' ? 'selected' : '' }}>Sudah Diambil</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div class="xl:col-span-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-2xl bg-primary-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-primary-700">
                        Tambahkan Mata Kuliah ke Rencana
                    </button>
                </div>
            </form>
        </div>

        <div class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-sm p-6">
            @if ($semesterPlans->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-slate-700 dark:text-slate-200">
                        <thead class="border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950">
                            <tr>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Rencana</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Semester</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Tahun Ajaran</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Mata Kuliah</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Dosen</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Target Nilai</th>
                                <th class="px-4 py-3 font-semibold uppercase tracking-[0.18em]">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                            @foreach ($semesterPlans as $plan)
                                @foreach ($plan->details as $detail)
                                    <tr>
                                        <td class="px-4 py-4 font-semibold text-slate-900 dark:text-white">
                                            {{ $plan->nama_rencana }}</td>
                                        <td class="px-4 py-4">{{ $plan->semester }}</td>
                                        <td class="px-4 py-4">{{ $plan->tahun_ajaran }}</td>
                                        <td class="px-4 py-4">
                                            {{ $detail->mataKuliah->nama ?? 'Mata Kuliah tidak tersedia' }}</td>
                                        <td class="px-4 py-4">{{ $detail->dosen->nama ?? 'Belum dipilih' }}</td>
                                        <td class="px-4 py-4">{{ $detail->target_nilai ?? '-' }}</td>
                                        <td class="px-4 py-4">
                                            <span
                                                class="inline-flex rounded-full px-3 py-1 text-[11px] font-semibold {{ $detail->status === 'taken' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400' : 'bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300' }}">
                                                {{ ucfirst($detail->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $semesterPlans->links('components.pagination.pagination') }}
                </div>
            @else
                <div class="py-12 text-center text-slate-500 dark:text-slate-400">
                    <x-empty-state icon="bookmark" title="Belum Ada Rencana Semester"
                        description="Anda belum membuat rencana semester. Mulai tambahkan mata kuliah yang ingin Anda ambil." />
                </div>
            @endif
        </div>
    </div>
@endsection
