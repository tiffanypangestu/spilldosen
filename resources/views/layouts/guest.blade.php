@extends('layouts.app')

@section('content')
<div class="min-h-screen flex flex-col justify-between bg-[#020817] relative overflow-hidden text-slate-200 antialiased selection:bg-primary-500/30 selection:text-primary-350">
    
    <!-- Glow effects & background abstract shapes -->
    <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
        <!-- Glow Blob 1 -->
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-650/25 blur-[120px]"></div>
        <!-- Glow Blob 2 -->
        <div class="absolute top-1/2 -right-40 w-[450px] h-[450px] rounded-full bg-indigo-600/20 blur-[130px]"></div>
        <!-- Glow Blob 3 -->
        <div class="absolute -bottom-40 left-1/3 w-[350px] h-[350px] rounded-full bg-violet-650/20 blur-[120px]"></div>
        
        <!-- Abstract Shapes Grid -->
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_80%_at_50%_-20%,rgba(120,119,198,0.15),rgba(255,255,255,0))]"></div>
        <div class="absolute inset-0 opacity-[0.02]" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%220 0 200 200%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.65%22 numOctaves=%223%22 stitchTiles=%22stitch%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22/%3E%3C/svg%3E');"></div>
    </div>

    <!-- Top Navbar Info / Links -->
    <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex justify-between items-center relative z-10">
        <a href="/" class="inline-flex items-center space-x-2 text-lg font-black text-white hover:opacity-90 transition-opacity">
            <svg class="h-6 w-6 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
            </svg>
            <span>SpillDosen <span class="text-primary-400">AI</span></span>
        </a>
    </div>

    <!-- Main Container -->
    <div class="flex flex-col items-center justify-center flex-grow px-4 sm:px-6 lg:px-8 pb-16 relative z-10">
        <div class="w-full max-w-[450px] animate-fade-in">
            <!-- Auth Card Wrapper -->
            <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 p-8 sm:p-10 text-slate-800 transition-all duration-300 hover:shadow-primary-500/5 hover:border-slate-200/80">
                @yield('guest_content')
            </div>
        </div>
    </div>

    <!-- Minimal Footer -->
    <footer class="py-6 text-center text-[10px] text-slate-500 dark:text-slate-500 border-t border-slate-900/40 relative z-10 bg-[#020817]/40 backdrop-blur-[2px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between space-y-2 sm:space-y-0">
            <div>
                &copy; {{ date('Y') }} SpillDosen AI. Hak Cipta Dilindungi.
            </div>
            <div class="flex items-center space-x-3">
                <a href="#" class="hover:text-slate-400 transition-colors">Kebijakan Privasi</a>
                <span>&middot;</span>
                <a href="#" class="hover:text-slate-400 transition-colors">Ketentuan Layanan</a>
            </div>
        </div>
    </footer>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(8px) scale(0.99);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .animate-fade-in {
        animation: fadeIn 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
</style>
@endsection
