@extends('layouts.public')

@section('title', 'Frequently Asked Questions - SpillDosen AI')
@section('description', 'Pertanyaan paling sering ditanyakan seputar cara kerja, anonimitas, dan fitur keamanan SpillDosen AI.')

@section('content')
    <!-- HERO TITLE -->
    <div class="relative pt-32 pb-12 overflow-hidden bg-radial-gradient">
        <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full bg-primary-500/10 blur-[120px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4 relative z-10">
            <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest bg-primary-50 dark:bg-slate-800 px-3.5 py-1.5 rounded-full">Pusat Bantuan</span>
            <h1 class="text-3xl sm:text-5xl font-black text-slate-900 dark:text-white leading-tight">
                Frequently Asked <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary-650 to-indigo-600">Questions</span>
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
                Temukan jawaban cepat atas kebingungan kamu mengenai kebebasan berpendapat, anonimitas, dan ulasan di platform kami.
            </p>
        </div>
    </div>

    <!-- FAQ SECTION -->
    <section class="py-16 bg-white dark:bg-slate-950">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Accordion -->
            <div class="divide-y divide-slate-150 dark:divide-slate-800 border border-slate-150 dark:border-slate-800 rounded-3xl overflow-hidden bg-white dark:bg-slate-900 shadow-xs">

                <!-- Item 1 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apa itu SpillDosen AI?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            SpillDosen AI adalah platform digital independen yang membantu mahasiswa Indonesia berbagi ulasan jujur tentang cara mengajar dosen, serta memanfaatkan teknologi AI untuk meringkas review panjang menjadi insight yang mudah dipahami — sehingga kamu bisa membuat keputusan KRS yang lebih cerdas.
                        </p>
                    </div>
                </div>

                <!-- Item 2 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apakah review bersifat anonim?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Ya! Privasi mahasiswa adalah prioritas kami. Kamu dapat mengaktifkan <strong class="text-slate-700 dark:text-slate-300">Anonymous Mode</strong> saat menulis review — nama, NIM, dan jurusan tidak akan ditampilkan kepada siapapun termasuk pihak kampus atau dosen yang bersangkutan.
                        </p>
                    </div>
                </div>

                <!-- Item 3 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana AI Summary bekerja?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            AI kami mengumpulkan seluruh ulasan untuk satu dosen, lalu memproses teksnya menggunakan model bahasa besar (LLM) untuk mengidentifikasi <strong class="text-slate-700 dark:text-slate-300">kelebihan</strong>, <strong class="text-slate-700 dark:text-slate-300">kekurangan</strong>, and <strong class="text-slate-700 dark:text-slate-300">gaya mengajar</strong> secara ringkas — dalam hitungan detik.
                        </p>
                    </div>
                </div>

                <!-- Item 4 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana menjaga keamanan data saya?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Platform kami menggunakan enkripsi modern dan memproses review secara independen. Data pribadimu <strong class="text-slate-700 dark:text-slate-300">tidak akan pernah dibagikan</strong> kepada pihak kampus, dosen, maupun pihak ketiga manapun tanpa persetujuanmu.
                        </p>
                    </div>
                </div>

                <!-- Item 5 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Apakah SpillDosen AI gratis digunakan?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Ya, fitur utama SpillDosen AI <strong class="text-slate-700 dark:text-slate-300">sepenuhnya gratis</strong> untuk semua mahasiswa. Cukup daftar dengan email kampus dan mulai eksplorasi database dosen, baca ulasan, serta tulis review pengalamanmu.
                        </p>
                    </div>
                </div>

                <!-- Item 6 -->
                <div class="faq-item">
                    <button
                        onclick="toggleFaq(this)"
                        class="faq-btn w-full flex items-center justify-between gap-4 px-6 py-5.5 text-left transition-all duration-200 hover:bg-slate-50 dark:hover:bg-slate-850 focus:outline-none"
                    >
                        <span class="text-sm font-semibold text-slate-800 dark:text-slate-100 faq-question">Bagaimana jika saya menemukan review palsu?</span>
                        <span class="faq-icon flex-shrink-0 h-8 w-8 rounded-xl flex items-center justify-center bg-slate-100 dark:bg-slate-800 transition-all duration-200">
                            <svg class="h-4 w-4 text-slate-500 dark:text-slate-400 transition-transform duration-300 faq-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>
                    <div class="faq-answer overflow-hidden transition-all duration-300 ease-in-out" style="max-height: 0;">
                        <p class="px-6 pb-5 pt-1 text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Gunakan tombol <strong class="text-slate-700 dark:text-slate-300">Laporkan</strong> yang tersedia di setiap review, atau kunjungi halaman <a href="{{ route('kebijakan.lapor') }}" class="text-primary-600 dark:text-primary-400 underline font-medium">Lapor Penyalahgunaan</a>. Tim moderasi kami akan meninjau dalam 1×24 jam hari kerja.
                        </p>
                    </div>
                </div>

            </div><!-- end accordion -->
        </div>

        <!-- FAQ JavaScript -->
        <script>
        function toggleFaq(btn) {
            const item = btn.closest('.faq-item');
            const answer = item.querySelector('.faq-answer');
            const chevron = btn.querySelector('.faq-chevron');
            const icon = btn.querySelector('.faq-icon');
            const question = btn.querySelector('.faq-question');
            const isOpen = answer.style.maxHeight !== '0px' && answer.style.maxHeight !== '';

            // Close all other items first
            document.querySelectorAll('.faq-item').forEach(function(el) {
                const a = el.querySelector('.faq-answer');
                const c = el.querySelector('.faq-chevron');
                const ic = el.querySelector('.faq-icon');
                const q = el.querySelector('.faq-question');
                const b = el.querySelector('.faq-btn');
                a.style.maxHeight = '0px';
                c.style.transform = 'rotate(0deg)';
                c.style.color = '';
                ic.style.backgroundColor = '';
                ic.style.color = '';
                q.style.color = '';
                b.style.backgroundColor = '';
                b.style.color = '';
            });

            // Open clicked item if it was closed
            if (!isOpen) {
                answer.style.maxHeight = answer.scrollHeight + 'px';
                chevron.style.transform = 'rotate(180deg)';
                chevron.style.color = '#ffffff';
                icon.style.backgroundColor = 'rgba(255,255,255,0.2)';
                btn.style.backgroundColor = '#1e293b';
                btn.style.color = '#ffffff';
                question.style.color = '#ffffff';
            }
        }
        </script>
    </section>
@endsection
