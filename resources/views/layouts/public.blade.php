<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SpillDosen AI - Pilih Dosen Terbaik untuk Semester Anda')</title>

    <!-- Meta SEO -->
    <meta name="description" content="@yield('description', 'SpillDosen AI membantu mahasiswa Indonesia menemukan dosen terbaik lewat ulasan jujur, analisis sentimen AI, statistik perkuliahan, dan perencana KRS pintar.')">
    <meta name="keywords"
        content="SpillDosen, ulasan dosen, KRS mahasiswa, review dosen, rating dosen, portal mahasiswa, kuliah">
    <meta name="author" content="SpillDosen AI">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="@yield('title', 'SpillDosen AI - Pilih Dosen Terbaik untuk Semester Anda')">
    <meta property="og:description" content="@yield('description', 'SpillDosen AI membantu mahasiswa Indonesia menemukan dosen terbaik lewat ulasan jujur, analisis sentimen AI, statistik perkuliahan, dan perencana KRS pintar.')">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url('/') }}">
    <meta property="twitter:title" content="@yield('title', 'SpillDosen AI - Pilih Dosen Terbaik untuk Semester Anda')">
    <meta property="twitter:description" content="@yield('description', 'SpillDosen AI membantu mahasiswa Indonesia menemukan dosen terbaik lewat ulasan jujur, analisis sentimen AI, statistik perkuliahan, dan perencana KRS pintar.')">

    <!-- Styles & Fonts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Alpine.js & CSS Overrides -->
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
    scrolled: false,
    mobileMenu: false,
    init() {
        window.addEventListener('scroll', () => {
            this.scrolled = window.scrollY > 20;
        });
    }
}"
    class="bg-slate-50 dark:bg-slate-950 text-slate-850 dark:text-slate-100 antialiased selection:bg-primary-500/20 selection:text-primary-750">

    <!-- NAVBAR -->
    <header
        :class="scrolled ?
            'bg-white/80 dark:bg-slate-950/80 backdrop-blur-md border-b border-slate-100 dark:border-slate-850 shadow-sm py-4' :
            'bg-transparent py-5'"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <!-- Logo -->
            <a href="{{ route('landing') }}"
                class="flex items-center space-x-2 text-lg font-black text-slate-900 dark:text-white">
                <svg class="h-6.5 w-6.5 text-primary-600 dark:text-primary-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span>SpillDosen <span class="text-primary-550 dark:text-primary-450 font-extrabold">AI</span></span>
            </a>

            <!-- Desktop Nav Menu -->
            <nav class="hidden md:flex items-center space-x-8 text-xs font-semibold text-slate-600 dark:text-slate-350">
                <a href="{{ route('public.fitur') }}"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors {{ request()->routeIs('public.fitur') ? 'text-primary-600 dark:text-primary-400 font-bold' : '' }}">Fitur</a>
                <a href="{{ route('public.dosen-terpopuler') }}"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors {{ request()->routeIs('public.dosen-terpopuler') ? 'text-primary-600 dark:text-primary-400 font-bold' : '' }}">Dosen
                    Terpopuler</a>
                <a href="{{ route('public.mata-kuliah') }}"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors {{ request()->routeIs('public.mata-kuliah') ? 'text-primary-600 dark:text-primary-400 font-bold' : '' }}">Mata
                    Kuliah</a>
                <a href="{{ route('public.testimoni') }}"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors {{ request()->routeIs('public.testimoni') ? 'text-primary-600 dark:text-primary-400 font-bold' : '' }}">Testimoni</a>
                <a href="{{ route('public.faq') }}"
                    class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors {{ request()->routeIs('public.faq') ? 'text-primary-600 dark:text-primary-400 font-bold' : '' }}">FAQ</a>
            </nav>

            <!-- CTA Actions -->
            <div class="hidden md:flex items-center space-x-2">
                @auth
                    <a href="{{ auth()->user()->role === 'Admin' ? '/admin/dashboard' : (auth()->user()->role === 'Moderator' ? '/moderator/dashboard' : '/mahasiswa/dashboard') }}"
                        class="px-4 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-700 rounded-xl shadow-xs transition-colors">Dashboard</a>
                @else
                    <a href="/login"
                        class="px-4 py-2 text-xs font-semibold text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Masuk
                    </a>
                    <a href="/register"
                        class="px-5 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-700 dark:bg-white dark:text-slate-900 dark:hover:bg-slate-100 rounded-xl shadow-sm transition-all duration-200">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Hamburger Button -->
            <button @click="mobileMenu = !mobileMenu"
                class="md:hidden p-2 text-slate-600 dark:text-slate-300 hover:text-primary-600 focus:outline-none transition-colors">
                <svg x-show="!mobileMenu" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="mobileMenu" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Mobile Drawer Menu -->
    <div x-show="mobileMenu" @click.away="mobileMenu = false" x-transition
        class="fixed inset-0 z-40 md:hidden bg-white dark:bg-slate-900 pt-20 px-6 border-b dark:border-slate-800"
        style="display: none;">
        <nav class="flex flex-col space-y-4 font-bold text-sm text-slate-700 dark:text-slate-300">
            <a href="{{ route('public.fitur') }}" class="text-left hover:text-primary-600">Fitur</a>
            <a href="{{ route('public.dosen-terpopuler') }}" class="text-left hover:text-primary-600">Dosen
                Terpopuler</a>
            <a href="{{ route('public.mata-kuliah') }}" class="text-left hover:text-primary-600">Mata Kuliah</a>
            <a href="{{ route('public.testimoni') }}" class="text-left hover:text-primary-600">Testimoni</a>
            <a href="{{ route('public.faq') }}" class="text-left hover:text-primary-600">FAQ</a>
            <div class="border-t border-slate-100 dark:border-slate-800 my-4 pt-4 flex flex-col space-y-3">
                @auth
                    <a href="{{ auth()->user()->role === 'Admin' ? '/admin/dashboard' : (auth()->user()->role === 'Moderator' ? '/moderator/dashboard' : '/mahasiswa/dashboard') }}"
                        class="text-center py-2.5 rounded-xl bg-primary-600 text-white font-semibold">Dashboard</a>
                @else
                    <a href="/login"
                        class="text-center py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold text-sm hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">Masuk</a>
                    <a href="/register"
                        class="text-center py-2.5 rounded-xl bg-slate-900 hover:bg-slate-700 text-white font-bold text-sm shadow-sm transition-colors">Daftar</a>
                @endauth
            </div>
        </nav>
    </div>

    <!-- MAIN CONTENT -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-400 py-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Brand Column -->
            <div class="space-y-4 md:col-span-1">
                <a href="{{ route('landing') }}" class="flex items-center space-x-2 text-white text-lg font-black">
                    <svg class="h-6.5 w-6.5 text-primary-500" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                    </svg>
                    <span>SpillDosen <span class="text-primary-400">AI</span></span>
                </a>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Platform independen ulasan dosen bertenaga AI pertama di Indonesia. Membantu mahasiswa memilih dosen
                    terbaik dengan ulasan jujur dan transparan.
                </p>
                <p class="text-[10px] text-slate-600">
                    &copy; {{ date('Y') }} SpillDosen AI. Hak Cipta Dilindungi.
                </p>
            </div>

            <!-- Links Column -->
            <div class="space-y-4">
                <h4 class="text-white text-xs font-black uppercase tracking-wider">Navigasi</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('public.fitur') }}" class="hover:text-white transition-colors">Fitur
                            Platform</a></li>
                    <li><a href="{{ route('public.dosen-terpopuler') }}"
                            class="hover:text-white transition-colors">Dosen Terpopuler</a></li>
                    <li><a href="{{ route('public.mata-kuliah') }}" class="hover:text-white transition-colors">Mata
                            Kuliah</a></li>
                    <li><a href="{{ route('public.testimoni') }}"
                            class="hover:text-white transition-colors">Testimoni Mahasiswa</a></li>
                    <li><a href="{{ route('public.faq') }}" class="hover:text-white transition-colors">FAQ</a></li>
                </ul>
            </div>

            <!-- Kebijakan Column -->
            <div class="space-y-4">
                <h4 class="text-white text-xs font-black uppercase tracking-wider">Kebijakan & Bantuan</h4>
                <ul class="space-y-2 text-xs">
                    <li><a href="{{ route('kebijakan.privasi') }}"
                            class="hover:text-white transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('kebijakan.syarat') }}" class="hover:text-white transition-colors">Syarat &
                            Ketentuan</a></li>
                    <li><a href="{{ route('kebijakan.komunitas') }}"
                            class="hover:text-white transition-colors">Panduan Komunitas</a></li>
                    <li><a href="{{ route('kebijakan.lapor') }}" class="hover:text-white transition-colors">Lapor
                            Penyalahgunaan</a></li>
                </ul>
            </div>
        </div>
    </footer>

</body>

</html>
