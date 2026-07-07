<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kebijakan') - SpillDosen AI</title>
    <meta name="description" content="@yield('description', 'Halaman kebijakan SpillDosen AI')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        h1, h2, h3, h4, .font-heading { font-family: 'Outfit', sans-serif; }
        [x-cloak] { display: none !important; }

        .prose h2 { font-family: 'Outfit', sans-serif; font-size: 1.15rem; font-weight: 700; color: #1e293b; margin-top: 2rem; margin-bottom: 0.5rem; }
        .prose h3 { font-family: 'Outfit', sans-serif; font-size: 0.95rem; font-weight: 600; color: #334155; margin-top: 1.25rem; margin-bottom: 0.3rem; }
        .prose p { font-size: 0.825rem; color: #475569; line-height: 1.75; margin-bottom: 0.85rem; }
        .prose ul { font-size: 0.825rem; color: #475569; line-height: 1.75; margin-bottom: 0.85rem; padding-left: 1.25rem; list-style: disc; }
        .prose li { margin-bottom: 0.25rem; }
        .prose a { color: #6366f1; text-decoration: underline; }
        .prose strong { color: #1e293b; font-weight: 600; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-slate-100 py-4 sticky top-0 z-40 shadow-xs">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            <a href="{{ route('landing') }}" class="flex items-center space-x-2 text-lg font-black text-slate-900">
                <svg class="h-6 w-6 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
                </svg>
                <span>SpillDosen <span class="text-primary-600">AI</span></span>
            </a>

            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ auth()->user()->role === 'Admin' ? '/admin/dashboard' : (auth()->user()->role === 'Moderator' ? '/moderator/dashboard' : '/mahasiswa/dashboard') }}" class="px-4 py-2 text-xs font-bold text-white bg-primary-600 hover:bg-primary-700 rounded-xl shadow-xs transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-xs font-bold text-slate-700 hover:text-slate-900 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-xs font-bold text-white bg-slate-900 hover:bg-slate-700 rounded-xl shadow-xs transition-colors">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-16">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-10">

            <!-- SIDEBAR NAVIGATION -->
            <aside class="hidden lg:block">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 sticky top-24">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-4">Kebijakan</p>
                    <nav class="space-y-1">
                        <a href="{{ route('kebijakan.privasi') }}"
                            class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors
                            {{ request()->routeIs('kebijakan.privasi') ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Kebijakan Privasi
                        </a>
                        <a href="{{ route('kebijakan.syarat') }}"
                            class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors
                            {{ request()->routeIs('kebijakan.syarat') ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            Syarat & Ketentuan
                        </a>
                        <a href="{{ route('kebijakan.komunitas') }}"
                            class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors
                            {{ request()->routeIs('kebijakan.komunitas') ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Panduan Komunitas
                        </a>
                        <a href="{{ route('kebijakan.lapor') }}"
                            class="flex items-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold transition-colors
                            {{ request()->routeIs('kebijakan.lapor') ? 'bg-slate-800 text-white' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                            <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Lapor Penyalahgunaan
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- CONTENT AREA -->
            <div class="lg:col-span-3">
                <!-- Mobile Nav (pill badges) -->
                <div class="lg:hidden flex flex-wrap gap-2 mb-6">
                    <a href="{{ route('kebijakan.privasi') }}" class="px-3 py-1.5 rounded-full text-[11px] font-semibold {{ request()->routeIs('kebijakan.privasi') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Privasi</a>
                    <a href="{{ route('kebijakan.syarat') }}" class="px-3 py-1.5 rounded-full text-[11px] font-semibold {{ request()->routeIs('kebijakan.syarat') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Syarat & Ketentuan</a>
                    <a href="{{ route('kebijakan.komunitas') }}" class="px-3 py-1.5 rounded-full text-[11px] font-semibold {{ request()->routeIs('kebijakan.komunitas') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Panduan Komunitas</a>
                    <a href="{{ route('kebijakan.lapor') }}" class="px-3 py-1.5 rounded-full text-[11px] font-semibold {{ request()->routeIs('kebijakan.lapor') ? 'bg-slate-800 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }} transition-colors">Lapor</a>
                </div>

                <!-- Card Container -->
                <div class="bg-white border border-slate-200 rounded-2xl p-8 shadow-xs">
                    @yield('content')
                </div>

                <!-- Updated Date -->
                <p class="mt-4 text-[10px] text-slate-400 text-right">Terakhir diperbarui: @yield('updated_at', date('d F Y'))</p>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-500 py-8 mt-16 border-t border-slate-800">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-4 text-[10px]">
            <p>&copy; {{ date('Y') }} SpillDosen AI. Seluruh Hak Cipta Dilindungi.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('kebijakan.privasi') }}" class="hover:text-slate-300 transition-colors">Privasi</a>
                <span>·</span>
                <a href="{{ route('kebijakan.syarat') }}" class="hover:text-slate-300 transition-colors">Syarat</a>
                <span>·</span>
                <a href="{{ route('kebijakan.komunitas') }}" class="hover:text-slate-300 transition-colors">Panduan</a>
                <span>·</span>
                <a href="{{ route('kebijakan.lapor') }}" class="hover:text-slate-300 transition-colors">Lapor</a>
                <span>·</span>
                <a href="{{ route('landing') }}" class="hover:text-slate-300 transition-colors">Beranda</a>
            </div>
        </div>
    </footer>

</body>
</html>
