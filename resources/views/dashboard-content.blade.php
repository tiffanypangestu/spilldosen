<div class="space-y-6 max-w-7xl mx-auto"
     x-data="{
         activeTab: 'univ',
         cityColors: {
             'Bandung': 'from-violet-500 to-purple-600 bg-violet-500/10 text-violet-700 dark:text-violet-400',
             'Yogyakarta': 'from-amber-500 to-orange-600 bg-amber-500/10 text-amber-700 dark:text-amber-400',
             'Surabaya': 'from-rose-500 to-pink-600 bg-rose-500/10 text-rose-700 dark:text-rose-400',
             'Semarang': 'from-teal-500 to-emerald-600 bg-teal-500/10 text-teal-700 dark:text-teal-400',
             'Bogor': 'from-green-500 to-lime-600 bg-green-500/10 text-green-700 dark:text-green-400',
             'Malang': 'from-cyan-500 to-sky-600 bg-cyan-500/10 text-cyan-700 dark:text-cyan-400',
             'Solo': 'from-orange-500 to-red-500 bg-orange-500/10 text-orange-700 dark:text-orange-400',
             'Jember': 'from-fuchsia-500 to-violet-600 bg-fuchsia-500/10 text-fuchsia-700 dark:text-fuchsia-400',
             'Depok': 'from-blue-600 to-indigo-600 bg-blue-600/10 text-blue-700 dark:text-blue-400'
         },
         getBadgeClass(kota) {
             return this.cityColors[kota] || 'from-primary-500 to-indigo-600 bg-slate-100 text-slate-700';
         },
         getGradient(kota) {
             const val = this.cityColors[kota] || 'from-primary-500 to-indigo-600';
             return val.split(' ')[0] + ' ' + val.split(' ')[1];
         },
         getInitial(nama) {
             const words = nama.split(' ');
             if (words.length >= 2) return words[0][0] + words[1][0];
             return nama.substring(0, 2);
         }
     }"
>
    <!-- Breadcrumb section -->
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => '#']]" />

    <!-- Welcome & Stats Ribbon -->
    <div class="bg-gradient-to-r from-slate-900 to-indigo-950 dark:from-slate-950 dark:to-indigo-950 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <div class="lg:col-span-7 space-y-3">
                <div class="inline-flex items-center space-x-2 bg-white/10 border border-white/10 px-3.5 py-1 rounded-full text-xs font-bold text-indigo-200">
                    <span>🌍 Jaringan Universitas Pulau Jawa</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Selamat Datang, {{ auth()->user()->nama }}!</h1>
                <p class="text-xs text-slate-350 leading-relaxed max-w-xl">
                    Anda sedang berada di dashboard utama <span class="font-bold text-white">SpillDosen AI</span>. Sistem kami telah memetakan data perguruan tinggi terbaik di Pulau Jawa lengkap dengan data program studi, dosen pengampu, serta ribuan ulasan ulasan akademis.
                </p>
            </div>
            
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                    <span class="text-2xl font-black text-white block">{{ $totalUniversitas }}</span>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block mt-0.5">Universitas</span>
                </div>
                <div class="bg-white/5 border border-white/10 rounded-2xl p-4 backdrop-blur-md">
                    <span class="text-2xl font-black text-white block">{{ $totalFakultas }}</span>
                    <span class="text-[10px] uppercase font-bold tracking-wider text-slate-400 block mt-0.5">Fakultas Terindeks</span>
                </div>
            </div>
        </div>
        <div class="absolute -right-10 -bottom-10 opacity-5 pointer-events-none">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
            </svg>
        </div>
    </div>

    <!-- Quick Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Dosen</span>
                <span class="h-6 w-6 rounded-lg bg-indigo-50 dark:bg-indigo-950/30 flex items-center justify-center text-indigo-600 dark:text-indigo-400 text-xs">👨‍🏫</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white mt-2">{{ $totalDosen }}</h3>
            <span class="text-[9px] text-slate-450 mt-1 block">Aktif Mengajar</span>
        </div>
        
        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Mata Kuliah</span>
                <span class="h-6 w-6 rounded-lg bg-emerald-50 dark:bg-emerald-950/30 flex items-center justify-center text-emerald-600 dark:text-emerald-400 text-xs">📖</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white mt-2">{{ $totalMataKuliah }}</h3>
            <span class="text-[9px] text-slate-450 mt-1 block">Tersebar di {{ $totalJurusan }} Jurusan</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Review Masuk</span>
                <span class="h-6 w-6 rounded-lg bg-amber-50 dark:bg-amber-950/30 flex items-center justify-center text-amber-600 dark:text-amber-400 text-xs">💬</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white mt-2">{{ $totalReview }}</h3>
            <span class="text-[9px] text-slate-450 mt-1 block">Ulasan Jujur & Riwayat</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Mahasiswa</span>
                <span class="h-6 w-6 rounded-lg bg-rose-50 dark:bg-rose-950/30 flex items-center justify-center text-rose-600 dark:text-rose-400 text-xs">🎓</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white mt-2">{{ $totalMahasiswa }}</h3>
            <span class="text-[9px] text-slate-450 mt-1 block">Pengguna Aktif</span>
        </div>

        <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm col-span-2 md:col-span-4 lg:col-span-1">
            <div class="flex items-center justify-between">
                <span class="text-[10px] font-bold text-slate-400 uppercase">Kota Cakupan</span>
                <span class="h-6 w-6 rounded-lg bg-teal-50 dark:bg-teal-950/30 flex items-center justify-center text-teal-600 dark:text-teal-400 text-xs">📍</span>
            </div>
            <h3 class="text-xl font-black text-slate-900 dark:text-white mt-2">{{ $sebaranKota->count() }}</h3>
            <span class="text-[9px] text-slate-450 mt-1 block">Kota di Jawa Terjangkau</span>
        </div>
    </div>

    <!-- Main Navigation Tabs for Dashboard Data -->
    <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-2">
        <div class="flex space-x-3 overflow-x-auto">
            <button @click="activeTab = 'univ'" :class="activeTab === 'univ' ? 'text-slate-900 dark:text-white border-b-2 border-slate-900 dark:border-white font-extrabold' : 'text-slate-400 hover:text-slate-600'" class="text-xs font-bold pb-2 px-1 transition-all focus:outline-none flex items-center space-x-1.5 whitespace-nowrap">
                <span>🏛️</span>
                <span>Universitas & Kota</span>
            </button>
            <button @click="activeTab = 'dosen'" :class="activeTab === 'dosen' ? 'text-slate-900 dark:text-white border-b-2 border-slate-900 dark:border-white font-extrabold' : 'text-slate-400 hover:text-slate-600'" class="text-xs font-bold pb-2 px-1 transition-all focus:outline-none flex items-center space-x-1.5 whitespace-nowrap">
                <span>👨‍🏫</span>
                <span>Dosen Terpopuler</span>
            </button>
            <button @click="activeTab = 'matakuliah'" :class="activeTab === 'matakuliah' ? 'text-slate-900 dark:text-white border-b-2 border-slate-900 dark:border-white font-extrabold' : 'text-slate-400 hover:text-slate-600'" class="text-xs font-bold pb-2 px-1 transition-all focus:outline-none flex items-center space-x-1.5 whitespace-nowrap">
                <span>📖</span>
                <span>Mata Kuliah Terpopuler</span>
            </button>
            <button @click="activeTab = 'rating'" :class="activeTab === 'rating' ? 'text-slate-900 dark:text-white border-b-2 border-slate-900 dark:border-white font-extrabold' : 'text-slate-400 hover:text-slate-600'" class="text-xs font-bold pb-2 px-1 transition-all focus:outline-none flex items-center space-x-1.5 whitespace-nowrap">
                <span>⭐</span>
                <span>Rata-Rata Rating Kampus</span>
            </button>
        </div>
    </div>

    <!-- TAB CONTENTS -->
    <div class="relative min-h-[400px]">
        <!-- UNIV TAB -->
        <div x-show="activeTab === 'univ'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Sebaran Kota list -->
                <div class="lg:col-span-4 bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-4">
                    <div>
                        <h2 class="text-sm font-black text-slate-900 dark:text-white">Sebaran Kota Administrasi</h2>
                        <p class="text-[10px] text-slate-450 mt-0.5">Jumlah Kampus dan Fakultas Terdaftar per Kota</p>
                    </div>

                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach($sebaranKota as $kota)
                            <div class="py-3 flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="inline-block px-2.5 py-1 rounded-lg text-[10px] font-black"
                                          :class="getBadgeClass('{{ $kota->kota }}')">
                                        {{ $kota->kota }}
                                    </span>
                                </div>
                                <div class="text-right text-[10px] font-semibold text-slate-500">
                                    <span class="font-bold text-slate-800 dark:text-slate-200">{{ $kota->univ_count }} Universitas</span>
                                    <span class="text-slate-400">&middot;</span>
                                    <span>{{ $kota->fak_count }} Fak</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Univ grid -->
                <div class="lg:col-span-8 space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-sm font-black text-slate-900 dark:text-white">Daftar Universitas Terindeks</h2>
                            <p class="text-[10px] text-slate-450">Institusi perguruan tinggi di wilayah Pulau Jawa</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($universitasJawa as $u)
                            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 flex items-center justify-between group hover:shadow-md transition-shadow">
                                <div class="flex items-center space-x-3">
                                    <div class="h-9 w-9 rounded-xl flex items-center justify-center text-white text-[10px] font-black shadow-md"
                                         :class="'bg-gradient-to-br ' + getGradient('{{ $u->kota }}')">
                                        <span x-text="getInitial('{{ $u->universitas }}')"></span>
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-800 dark:text-white leading-tight line-clamp-1">{{ $u->universitas }}</h4>
                                        <span class="text-[9px] text-slate-450 flex items-center mt-0.5 space-x-1">
                                            <span>📍 {{ $u->kota }}</span>
                                            <span>&middot;</span>
                                            <span>Jawa</span>
                                        </span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full text-[8px] font-extrabold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-350">
                                    {{ $u->fakultas_count }} Fak
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- DOSEN TAB -->
        <div x-show="activeTab === 'dosen'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($dosenTerpopuler as $dosen)
                    <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-5 flex flex-col justify-between h-56 shadow-sm hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex items-center space-x-3 mb-3">
                                <div class="h-10 w-10 rounded-full bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-slate-650 dark:text-slate-350 font-bold text-xs">
                                    {{ substr($dosen->nama, 0, 2) }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-1">{{ $dosen->nama }}</h4>
                                    <span class="text-[9px] text-slate-450 line-clamp-1">{{ $dosen->jurusan->nama ?? 'Jurusan' }}</span>
                                </div>
                            </div>

                            <div class="space-y-2 mt-4 text-[10px]">
                                <div class="flex justify-between">
                                    <span class="text-slate-450">Kualitas Mengajar (Rata-rata)</span>
                                    <span class="font-extrabold text-amber-500">★ {{ number_format($dosen->reviews_avg_kualitas_mengajar ?? 4.5, 1) }} / 5.0</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-450">Total Ulasan Masuk</span>
                                    <span class="font-bold text-slate-700 dark:text-slate-300">{{ $dosen->reviews_count }} Ulasan</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-450">Universitas</span>
                                    <span class="font-semibold text-slate-600 dark:text-slate-350">{{ $dosen->fakultas->universitas ?? 'Universitas' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100 dark:border-slate-800">
                            <a href="/mahasiswa/dosen" class="block w-full py-2 text-center text-[10px] font-bold text-white bg-slate-900 dark:bg-white dark:text-slate-900 rounded-xl transition-colors hover:bg-slate-850 dark:hover:bg-slate-100">
                                Jelajahi Profil Dosen
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- MATAKULIAH TAB -->
        <div x-show="activeTab === 'matakuliah'" x-cloak class="space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($mataKuliahTerpopuler as $mk)
                    <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-2xl p-4 shadow-sm flex flex-col justify-between h-44 hover:shadow-md transition-shadow">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[8px] font-bold">
                                    Sem: {{ $mk->semester }} &middot; SKS: {{ $mk->sks }}
                                </span>
                                <span class="text-[9px] font-bold text-amber-500">★ {{ number_format($mk->reviews_avg_kualitas_mengajar ?? 4.4, 1) }}</span>
                            </div>
                            <h4 class="text-xs font-bold text-slate-800 dark:text-white mt-2.5 line-clamp-2 leading-relaxed">{{ $mk->nama }}</h4>
                            <p class="text-[8px] text-slate-450 mt-1 line-clamp-1">{{ $mk->jurusan->nama ?? 'Jurusan' }}</p>
                        </div>
                        <div class="pt-3 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between text-[9px] text-slate-450">
                            <span>{{ $mk->reviews_count }} Reviewer</span>
                            <a href="/mahasiswa/mata-kuliah" class="font-bold text-slate-850 dark:text-slate-200 hover:underline">Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- RATING TAB -->
        <div x-show="activeTab === 'rating'" x-cloak class="space-y-6">
            <div class="bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-4">
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white">Peringkat & Kualitas Akademis Kampus</h3>
                    <p class="text-[10px] text-slate-450">Diurutkan berdasarkan total interaksi review masuk</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 dark:border-slate-800 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                                <th class="pb-3">Universitas</th>
                                <th class="pb-3">Kota</th>
                                <th class="pb-3 text-center">Rata-Rata Kualitas Mengajar</th>
                                <th class="pb-3 text-center">Rata-Rata Keramahan</th>
                                <th class="pb-3 text-right">Total Ulasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-[11px]">
                            @forelse($ratingPerUniversitas as $rating)
                                <tr>
                                    <td class="py-3 font-bold text-slate-800 dark:text-white">{{ $rating->universitas }}</td>
                                    <td class="py-3 text-slate-500">📍 {{ $rating->kota }}</td>
                                    <td class="py-3 text-center font-extrabold text-amber-500">★ {{ number_format($rating->avg_kualitas, 2) }}</td>
                                    <td class="py-3 text-center font-bold text-indigo-600 dark:text-indigo-400">{{ number_format($rating->avg_keramahan, 2) }} / 5.00</td>
                                    <td class="py-3 text-right font-semibold text-slate-700 dark:text-slate-350">{{ $rating->total_review }} ulasan</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">Belum ada review untuk kalkulasi peringkat universitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Second Row: Recent Reviews & Top Jurusan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 pt-4 border-t border-slate-200 dark:border-slate-800">
        <!-- Recent Reviews List -->
        <div class="lg:col-span-7 bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-4">
            <div>
                <h3 class="text-sm font-black text-slate-900 dark:text-white">Ulasan Terbaru Mahasiswa</h3>
                <p class="text-[10px] text-slate-450 mt-0.5">Umpan balik real-time perkuliahan minggu ini</p>
            </div>

            <div class="space-y-4">
                @forelse($reviewTerbaru as $rev)
                    <div class="p-3.5 bg-slate-50 dark:bg-slate-850/50 rounded-2xl border border-slate-100 dark:border-slate-800 space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold text-slate-800 dark:text-slate-200">
                                {{ $rev->anonim ? 'Mahasiswa Anonim' : ($rev->user->nama ?? 'Mahasiswa') }}
                            </span>
                            <span class="text-[9px] text-slate-450">{{ $rev->created_at->diffForHumans() }}</span>
                        </div>
                        <h5 class="text-[10px] font-black text-indigo-600 dark:text-indigo-400">"{{ $rev->judul }}"</h5>
                        <p class="text-[10px] text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-2">{{ $rev->isi_review }}</p>
                        <div class="pt-2 flex items-center justify-between text-[8px] text-slate-450 border-t border-slate-200/40 dark:border-slate-800">
                            <span>Dosen: <strong class="text-slate-600 dark:text-slate-350">{{ $rev->dosen->nama ?? 'Dosen' }}</strong></span>
                            <span>Kuliah: <strong class="text-slate-600 dark:text-slate-350">{{ $rev->mataKuliah->nama ?? 'Mata Kuliah' }}</strong></span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-slate-400 text-xs">Belum ada review terbaru di database.</div>
                @endforelse
            </div>
        </div>

        <!-- Jurusan Terbanyak Dosen -->
        <div class="lg:col-span-5 bg-white dark:bg-slate-900 border border-slate-200/60 dark:border-slate-800 rounded-3xl p-5 shadow-sm space-y-4 flex flex-col justify-between">
            <div class="space-y-4">
                <div>
                    <h3 class="text-sm font-black text-slate-900 dark:text-white">Program Studi Teraktif</h3>
                    <p class="text-[10px] text-slate-450 mt-0.5">Jurusan terpopuler dengan jumlah dosen terbanyak</p>
                </div>

                <div class="space-y-3">
                    @foreach($jurusanTerbanyakDosen as $jur)
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[10px] font-bold">
                                <span class="text-slate-800 dark:text-slate-200 line-clamp-1">{{ $jur->nama }}</span>
                                <span class="text-slate-550">{{ $jur->dosens_count }} Dosen</span>
                            </div>
                            <div class="w-full bg-slate-100 dark:bg-slate-800 rounded-full h-1.5 overflow-hidden">
                                <div class="bg-gradient-to-r from-primary-500 to-indigo-600 h-1.5 rounded-full"
                                     style="width: {{ min(100, max(15, ($jur->dosens_count / max(1, $jurusanTerbanyakDosen->max('dosens_count'))) * 100)) }}%"></div>
                            </div>
                            <span class="text-[8px] text-slate-400 dark:text-slate-500 block">{{ $jur->fakultas->nama ?? 'Fakultas' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-slate-100 dark:border-slate-800 flex justify-between items-center text-[10px]">
                <span class="text-slate-400">Total Program Studi Terdaftar:</span>
                <strong class="text-slate-800 dark:text-slate-200 font-extrabold">{{ $totalJurusan }} Program Studi</strong>
            </div>
        </div>
    </div>
</div>
