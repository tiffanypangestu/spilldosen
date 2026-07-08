<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Dosen Terlengkap - SpillDosen AI</title>

    <!-- Meta SEO -->
    <meta name="description"
        content="Temukan database dosen perguruan tinggi terlengkap di Indonesia. Baca ulasan, rating keaktifan, dan evaluasi pengajaran mahasiswa secara terbuka di SpillDosen AI.">
    <meta name="keywords" content="Daftar Dosen, Universitas, KRS, Rating Dosen, Evaluasi Akademik, Indonesia">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/dosen') }}">
    <meta property="og:title" content="Daftar Dosen Terlengkap - SpillDosen AI">
    <meta property="og:description"
        content="Temukan database dosen perguruan tinggi terlengkap di Indonesia. Baca ulasan, rating keaktifan, dan evaluasi pengajaran mahasiswa secara terbuka di SpillDosen AI.">

    <!-- Styles & Fonts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        h1,
        h2,
        h3,
        h4,
        .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{
    mobileSidebar: false,
    viewMode: localStorage.getItem('viewMode') || 'grid'
}" class="bg-slate-50 dark:bg-slate-950 text-slate-850 dark:text-slate-100 antialiased">

    <!-- Schema.org -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "WebPage",
      "name": "Direktori Dosen - SpillDosen AI",
      "description": "Daftar ulasan dosen perguruan tinggi terlengkap di Indonesia.",
      "publisher": {
        "@@type": "Organization",
        "name": "SpillDosen AI"
      }
    }
    </script>

    <!-- NAVBAR -->
    <header
        class="bg-white dark:bg-slate-900 border-b border-slate-100 dark:border-slate-800 py-4 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="/" class="flex items-center space-x-2 text-lg font-black text-slate-900 dark:text-white">
                <svg class="h-6.5 w-6.5 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span>SpillDosen <span class="text-primary-550 dark:text-primary-450 font-extrabold">AI</span></span>
            </a>

            <div class="flex items-center space-x-3">
                <a href="/login"
                    class="px-4 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 transition-colors">Masuk</a>
                <a href="/register"
                    class="px-4 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-700 rounded-xl shadow-xs transition-colors">Daftar</a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- BREADCRUMBS -->
        <nav class="flex mb-6 text-xs text-slate-500 font-semibold" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2">
                <li>
                    <a href="/" class="hover:text-primary-600 transition-colors">Beranda</a>
                </li>
                <li>
                    <span class="text-slate-400 mx-1">/</span>
                </li>
                <li class="text-slate-800 dark:text-slate-350">Daftar Dosen</li>
            </ol>
        </nav>

        <div class="mb-8">
            <h1 class="text-3xl font-black text-slate-900 dark:text-white">Direktori Dosen Universitas di Pulau Jawa</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Cari, filter, dan telusuri profil dosen perguruan tinggi Jawa berdasarkan ulasan akademik mahasiswa.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

            <!-- LEFT FILTER SIDEBAR (Desktop) -->
            <aside class="hidden lg:block space-y-6">
                <form action="/dosen" method="GET" class="space-y-6">
                    @if (request('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    @if (request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif

                    <!-- Universitas Filter -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 rounded-2xl">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Universitas</h3>
                        <select name="universitas" onchange="this.form.submit()"
                            class="w-full text-xs bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-1 focus:ring-primary-500">
                            <option value="">Semua Universitas</option>
                            @foreach ($universities as $univ)
                                <option value="{{ $univ }}"
                                    {{ request('universitas') == $univ ? 'selected' : '' }}>{{ $univ }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Fakultas Filter -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 rounded-2xl">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Fakultas</h3>
                        <select name="fakultas_id" onchange="this.form.submit()"
                            class="w-full text-xs bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-1 focus:ring-primary-500">
                            <option value="">Semua Fakultas</option>
                            @foreach ($faculties as $fac)
                                <option value="{{ $fac->id }}"
                                    {{ request('fakultas_id') == $fac->id ? 'selected' : '' }}>{{ $fac->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jurusan Filter -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 rounded-2xl">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Jurusan</h3>
                        <select name="jurusan_id" onchange="this.form.submit()"
                            class="w-full text-xs bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl p-2.5 text-slate-700 dark:text-slate-300 focus:outline-none focus:ring-1 focus:ring-primary-500">
                            <option value="">Semua Jurusan</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept->id }}"
                                    {{ request('jurusan_id') == $dept->id ? 'selected' : '' }}>{{ $dept->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Rating Filter -->
                    <div
                        class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-5 rounded-2xl">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Rating Minimum</h3>
                        <div class="space-y-2 text-xs">
                            <label class="flex items-center space-x-2.5 cursor-pointer">
                                <input type="radio" name="rating" value=""
                                    {{ !request('rating') ? 'checked' : '' }} onchange="this.form.submit()"
                                    class="text-primary-600 focus:ring-primary-500">
                                <span>Semua Rating</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer">
                                <input type="radio" name="rating" value="4.5"
                                    {{ request('rating') == '4.5' ? 'checked' : '' }} onchange="this.form.submit()"
                                    class="text-primary-600 focus:ring-primary-500">
                                <span class="text-amber-500">★ 4.5 Ke atas</span>
                            </label>
                            <label class="flex items-center space-x-2.5 cursor-pointer">
                                <input type="radio" name="rating" value="4.0"
                                    {{ request('rating') == '4.0' ? 'checked' : '' }} onchange="this.form.submit()"
                                    class="text-primary-600 focus:ring-primary-500">
                                <span class="text-amber-500">★ 4.0 Ke atas</span>
                            </label>
                        </div>
                    </div>

                    <!-- Reset Filters Button -->
                    @if (request('universitas') || request('fakultas_id') || request('jurusan_id') || request('rating') || request('q'))
                        <a href="/dosen"
                            class="block w-full py-2.5 text-center text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                            Bersihkan Filter
                        </a>
                    @endif
                </form>
            </aside>

            <!-- RIGHT DIRECTORY LISTING -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Search & Layout Toggle Panel -->
                <div x-data="{
                    searchQuery: '{{ request('q') }}',
                    searchTimer: null,
                    submitSearch() {
                        clearTimeout(this.searchTimer);
                        this.searchTimer = setTimeout(() => {
                            document.getElementById('search-form').submit();
                        }, 400);
                    }
                }"
                    class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 p-4 rounded-2xl flex flex-col md:flex-row gap-4 items-center justify-between shadow-xs">

                    <!-- Search Input with Debounce -->
                    <form id="search-form" action="/dosen" method="GET" class="w-full md:max-w-md">
                        @if (request('universitas'))
                            <input type="hidden" name="universitas" value="{{ request('universitas') }}">
                        @endif
                        @if (request('fakultas_id'))
                            <input type="hidden" name="fakultas_id" value="{{ request('fakultas_id') }}">
                        @endif
                        @if (request('jurusan_id'))
                            <input type="hidden" name="jurusan_id" value="{{ request('jurusan_id') }}">
                        @endif
                        @if (request('rating'))
                            <input type="hidden" name="rating" value="{{ request('rating') }}">
                        @endif
                        @if (request('sort'))
                            <input type="hidden" name="sort" value="{{ request('sort') }}">
                        @endif
                        <div class="relative">
                            <input type="text" name="q" x-model="searchQuery" @input="submitSearch()"
                                @keydown.enter.prevent="$el.closest('form').submit()" value="{{ request('q') }}"
                                placeholder="Cari dosen, keahlian, atau matakuliah..." autocomplete="off"
                                class="w-full pl-10 pr-10 py-2.5 text-xs bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 transition-all placeholder:text-slate-400">
                            <!-- Search Icon -->
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                            <!-- Clear Button -->
                            <button x-show="searchQuery.length > 0"
                                @click="searchQuery = ''; $nextTick(() => document.getElementById('search-form').submit())"
                                type="button"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
                                style="display: none;">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </form>

                    <!-- Sort & View Toggle -->
                    <div class="flex items-center space-x-3 w-full md:w-auto justify-between md:justify-end">
                        <!-- Sort Dropdown -->
                        <form id="sort-form" action="/dosen" method="GET">
                            @if (request('q'))
                                <input type="hidden" name="q" value="{{ request('q') }}">
                            @endif
                            @if (request('universitas'))
                                <input type="hidden" name="universitas" value="{{ request('universitas') }}">
                            @endif
                            @if (request('fakultas_id'))
                                <input type="hidden" name="fakultas_id" value="{{ request('fakultas_id') }}">
                            @endif
                            @if (request('jurusan_id'))
                                <input type="hidden" name="jurusan_id" value="{{ request('jurusan_id') }}">
                            @endif
                            @if (request('rating'))
                                <input type="hidden" name="rating" value="{{ request('rating') }}">
                            @endif
                            <select name="sort" onchange="this.form.submit()"
                                class="text-xs bg-slate-50 dark:bg-slate-850 border border-slate-200 dark:border-slate-800 rounded-xl px-3 py-2.5 text-slate-700 dark:text-slate-350 focus:outline-none focus:ring-1 focus:ring-primary-500 cursor-pointer">
                                <option value="rating_desc"
                                    {{ request('sort', 'rating_desc') == 'rating_desc' ? 'selected' : '' }}>⭐ Rating
                                    Tertinggi</option>
                                <option value="reviews_desc"
                                    {{ request('sort') == 'reviews_desc' ? 'selected' : '' }}>💬 Ulasan Terbanyak
                                </option>
                                <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>🔤 Nama
                                    A-Z</option>
                                <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>🔤
                                    Nama Z-A</option>
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>🕐 Terbaru
                                </option>
                            </select>
                        </form>

                        <!-- Grid/List Toggle -->
                        <div
                            class="flex border border-slate-200 dark:border-slate-800 rounded-xl p-0.5 bg-slate-50 dark:bg-slate-850">
                            <button @click="viewMode = 'grid'; localStorage.setItem('viewMode', 'grid')"
                                :class="viewMode === 'grid' ?
                                    'bg-white dark:bg-slate-900 shadow-sm text-primary-600 dark:text-primary-400' :
                                    'text-slate-400 hover:text-slate-600'"
                                class="p-2 rounded-lg focus:outline-none transition-all" title="Grid View">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </button>
                            <button @click="viewMode = 'list'; localStorage.setItem('viewMode', 'list')"
                                :class="viewMode === 'list' ?
                                    'bg-white dark:bg-slate-900 shadow-sm text-primary-600 dark:text-primary-400' :
                                    'text-slate-400 hover:text-slate-600'"
                                class="p-2 rounded-lg focus:outline-none transition-all" title="List View">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Result Count -->
                <div class="flex items-center justify-between text-xs text-slate-500">
                    <span>
                        Menampilkan <strong
                            class="text-slate-700 dark:text-slate-300">{{ $lecturers->firstItem() ?? 0 }}-{{ $lecturers->lastItem() ?? 0 }}</strong>
                        dari <strong class="text-slate-700 dark:text-slate-300">{{ $lecturers->total() }}</strong>
                        dosen
                        @if (request('q'))
                            untuk kata kunci <em class="text-primary-600 font-semibold">"{{ request('q') }}"</em>
                        @endif
                    </span>
                    @if (request('q') || request('universitas') || request('fakultas_id') || request('jurusan_id') || request('rating'))
                        <a href="/dosen"
                            class="text-red-500 hover:text-red-700 font-semibold flex items-center gap-1 transition-colors">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Reset filter
                        </a>
                    @endif
                </div>


                <div :class="viewMode === 'grid' ? 'grid grid-cols-1 md:grid-cols-2 gap-6' : 'space-y-4'">
                    @forelse($lecturers as $dosen)
                        @php
                            $ratingAvg = $dosen->reviews_avg_kualitas_mengajar ?? 0;
                            $isTopRated = $ratingAvg >= 4.5;
                            $isTrending = $dosen->reviews_count >= 10;
                            $isNew = $dosen->created_at->gt(now()->subMonth());
                        @endphp

                        <!-- Grid Card View -->
                        <div x-show="viewMode === 'grid'"
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-6 flex flex-col justify-between h-72 shadow-xs transition-shadow hover:shadow-md">
                            <div>
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center space-x-3">
                                        <div
                                            class="h-11 w-11 rounded-full bg-primary-100 dark:bg-slate-800 text-primary-750 dark:text-primary-400 font-extrabold flex items-center justify-center text-xs">
                                            {{ substr($dosen->nama, 0, 2) }}
                                        </div>
                                        <div>
                                            <h3 class="text-xs font-bold text-slate-900 dark:text-white line-clamp-1">
                                                {{ $dosen->nama }}</h3>
                                            <p
                                                class="text-[9px] text-slate-455 dark:text-slate-400 mt-0.5 line-clamp-1">
                                                {{ $dosen->jurusan->nama ?? 'Jurusan' }}</p>
                                        </div>
                                    </div>

                                    <!-- Badges -->
                                    <div class="flex flex-col space-y-1 items-end">
                                        @if ($isTopRated)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-lg text-[8px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400">Top
                                                Rated</span>
                                        @endif
                                        @if ($isTrending)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-lg text-[8px] font-bold bg-blue-50 text-blue-700 dark:bg-blue-950/20 dark:text-blue-400">Trending</span>
                                        @endif
                                        @if ($isNew)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded-lg text-[8px] font-bold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/20 dark:text-emerald-400">Baru</span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Metadata info -->
                                <div class="mt-4 space-y-1.5 text-xs">
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Fakultas:</span>
                                        <span
                                            class="text-slate-700 dark:text-slate-300 font-medium line-clamp-1">{{ $dosen->fakultas->nama ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Bidang Keahlian:</span>
                                        <span
                                            class="text-slate-700 dark:text-slate-300 font-medium line-clamp-1">{{ $dosen->bidang_keahlian ?? '-' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-400">Mata Kuliah Diampu:</span>
                                        <span class="text-slate-750 dark:text-slate-350 font-bold line-clamp-1">
                                            {{ $dosen->mataKuliahs->pluck('nama')->implode(', ') ?: '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="pt-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between">
                                <div class="flex items-center space-x-1.5 text-xs">
                                    <span class="text-amber-500 font-bold">★
                                        {{ number_format($ratingAvg ?: 4.5, 1) }}</span>
                                    <span class="text-slate-400">({{ $dosen->reviews_count }} Ulasan)</span>
                                </div>
                                <a href="{{ route('public.dosen.show', $dosen) }}"
                                    class="px-4 py-1.5 bg-primary-600 hover:bg-primary-700 text-white rounded-xl text-[10px] font-bold transition-colors">
                                    Lihat Profil
                                </a>
                            </div>
                        </div>

                        <!-- List Row View -->
                        <div x-show="viewMode === 'list'"
                            class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl p-5 flex flex-col md:flex-row md:items-center justify-between gap-4 shadow-xs hover:shadow-md transition-shadow"
                            style="display: none;">
                            <div class="flex items-center space-x-4">
                                <div
                                    class="h-12 w-12 rounded-full bg-primary-100 dark:bg-slate-800 text-primary-750 dark:text-primary-400 font-extrabold flex items-center justify-center text-sm flex-shrink-0">
                                    {{ substr($dosen->nama, 0, 2) }}
                                </div>
                                <div>
                                    <div class="flex items-center space-x-2 flex-wrap">
                                        <h3 class="text-xs font-bold text-slate-900 dark:text-white">
                                            {{ $dosen->nama }}</h3>
                                        @if ($isTopRated)
                                            <span
                                                class="px-1.5 py-0.5 rounded-lg text-[7px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400">Top
                                                Rated</span>
                                        @endif
                                    </div>
                                    <p class="text-[10px] text-slate-500 mt-0.5">{{ $dosen->fakultas->nama ?? '-' }}
                                        &middot; {{ $dosen->jurusan->nama ?? '-' }}</p>
                                    <p class="text-[9px] text-slate-400 mt-1">Keahlian:
                                        {{ $dosen->bidang_keahlian ?: '-' }}</p>
                                </div>
                            </div>

                            <div
                                class="flex flex-col md:flex-row items-start md:items-center justify-between md:space-x-8 gap-3 border-t md:border-t-0 pt-3 md:pt-0 border-slate-100 dark:border-slate-850">
                                <div class="text-xs">
                                    <div class="flex items-center space-x-1">
                                        <span class="text-amber-500 font-bold">★
                                            {{ number_format($ratingAvg ?: 4.5, 1) }}</span>
                                        <span class="text-slate-450">({{ $dosen->reviews_count }} Ulasan)</span>
                                    </div>
                                    <p class="text-[9px] text-slate-450 mt-1 max-w-[200px] line-clamp-1">MK:
                                        {{ $dosen->mataKuliahs->pluck('nama')->implode(', ') ?: '-' }}</p>
                                </div>
                                <a href="{{ route('public.dosen.show', $dosen) }}"
                                    class="px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-xl text-[10px] font-bold transition-colors w-full md:w-auto text-center">
                                    Lihat Profil
                                </a>
                            </div>
                        </div>
                    @empty
                        <!-- EMPTY STATE -->
                        <div
                            class="col-span-full bg-white dark:bg-slate-900 border border-slate-250 dark:border-slate-800 rounded-3xl p-12 text-center shadow-xs">
                            <svg class="h-10 w-10 mx-auto text-slate-400 dark:text-slate-550 mb-3" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.637 10.637z" />
                            </svg>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-slate-200">Hasil Pencarian Tidak
                                Ditemukan</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1 max-w-sm mx-auto">Kami tidak
                                dapat menemukan nama dosen atau mata kuliah yang Anda cari. Coba ubah kata kunci
                                pencarian Anda.</p>
                            <a href="/dosen"
                                class="inline-block mt-4 px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-bold text-slate-750 transition-colors">
                                Reset Pencarian
                            </a>
                        </div>
                    @endforelse
                </div>

                <!-- PAGINATION -->
                <div class="pt-6 border-t border-slate-100 dark:border-slate-850">
                    {{ $lecturers->links() }}
                </div>

            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-12 border-t border-slate-800 mt-20">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center space-x-2 text-white font-black">
                <svg class="h-5.5 w-5.5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span>SpillDosen <span class="text-primary-400">AI</span></span>
            </div>
            <p>&copy; {{ date('Y') }} SpillDosen AI. Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>

</html>
