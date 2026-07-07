<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Breadcrumb section -->
    <x-breadcrumb :items="[['label' => 'Dashboard', 'url' => '#']]" />

    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-primary-600 to-indigo-700 dark:from-primary-750 dark:to-indigo-900 rounded-3xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
        <div class="relative z-10 max-w-xl">
            <h1 class="text-xl sm:text-2xl font-black">Selamat datang di SpillDosen AI!</h1>
            <p class="text-xs text-primary-100 mt-2 leading-relaxed">
                Anda login sebagai <span class="font-bold underline">{{ auth()->user()->nama }}</span> (Peran: {{ auth()->user()->role }}). Platform ini dirancang untuk memudahkan evaluasi ulasan dosen secara transparan, berbasis AI sentimen analisis, serta perencanaan semester yang cerdas.
            </p>
        </div>
        <div class="absolute -right-10 -bottom-10 opacity-15">
            <svg class="w-64 h-64" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 3v1m6.364.364l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 113.536 3.536 3.062 3.062 0 01-5-2.286z" />
            </svg>
        </div>
    </div>

    <!-- Layout Info Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- User Info Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold text-primary-600 dark:text-primary-400 uppercase tracking-widest">Informasi Pengguna</span>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mt-1">{{ auth()->user()->nama }}</h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ auth()->user()->email }}</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-primary-50 text-primary-700 dark:bg-primary-950/30 dark:text-primary-400">
                        {{ auth()->user()->role }}
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 dark:bg-emerald-950/30 dark:text-emerald-400">
                        Status: {{ auth()->user()->status }}
                    </span>
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-850">
                <a href="/profile/edit" class="text-xs font-semibold text-primary-600 dark:text-primary-400 hover:underline flex items-center">
                    Ubah data profil &rarr;
                </a>
            </div>
        </div>

        <!-- Badges Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase tracking-widest">Pencapaian Anda</span>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mt-1">Lencana (Badges)</h2>
                
                <div class="mt-4 flex flex-wrap gap-2">
                    @forelse(auth()->user()->badges ?? [] as $badge)
                        <span class="inline-flex items-center px-2.5 py-1 rounded-xl text-xs font-medium bg-amber-50 text-amber-700 dark:bg-amber-950/20 dark:text-amber-400 border border-amber-100 dark:border-amber-900/50">
                            {{ $badge->nama }}
                        </span>
                    @empty
                        <span class="text-xs text-slate-400 dark:text-slate-500">Belum ada lencana yang diraih.</span>
                    @endforelse
                </div>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-850">
                <span class="text-[10px] text-slate-400">Tulis ulasan pertama Anda untuk mendapat lencana!</span>
            </div>
        </div>

        <!-- Setting Card -->
        <div class="bg-white dark:bg-slate-900 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-800 p-6 flex flex-col justify-between">
            <div>
                <span class="text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase tracking-widest">Aplikasi</span>
                <h2 class="text-lg font-bold text-slate-900 dark:text-white mt-1">Preferensi Tampilan</h2>
                <p class="text-xs text-slate-550 dark:text-slate-400 mt-2 leading-relaxed">
                    Sistem ini mendukung mode gelap otomatis yang sinkron dengan setelan browser Anda atau diubah secara manual di bilah navigasi atas.
                </p>
            </div>
            <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-850 flex items-center justify-between">
                <span class="text-xs text-slate-500">Ubah Tema:</span>
                <button 
                    @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                    class="py-1 px-3 border border-slate-200 dark:border-slate-800 hover:bg-slate-50 dark:hover:bg-slate-800 rounded-xl text-xs font-semibold transition-colors"
                >
                    <span x-show="!darkMode">Mode Gelap</span>
                    <span x-show="darkMode">Mode Terang</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Component Demonstration Section -->
    <div class="pt-4 border-t border-slate-200 dark:border-slate-800">
        <h2 class="text-md font-bold text-slate-900 dark:text-white mb-4">Galeri Komponen Reusable</h2>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Loading States Demonstration -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Komponen Loading & Skeletons</h3>
                
                <div class="space-y-6" x-data="{ currentTab: 'card' }">
                    <div class="flex space-x-2 border-b border-slate-100 dark:border-slate-800 pb-2">
                        <button @click="currentTab = 'card'" :class="currentTab === 'card' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Card Skeleton</button>
                        <button @click="currentTab = 'table'" :class="currentTab === 'table' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Table Skeleton</button>
                        <button @click="currentTab = 'spinner'" :class="currentTab === 'spinner' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Spinner</button>
                    </div>

                    <div class="pt-2">
                        <div x-show="currentTab === 'card'">
                            <x-loading type="card" />
                        </div>
                        <div x-show="currentTab === 'table'">
                            <x-loading type="table" :rows="3" :cols="3" />
                        </div>
                        <div x-show="currentTab === 'spinner'">
                            <x-loading type="spinner" />
                        </div>
                    </div>
                </div>
            </div>

            <!-- Empty States Demonstration -->
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-6 flex flex-col justify-between">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Komponen Empty State</h3>
                
                <div x-data="{ currentIcon: 'default' }">
                    <div class="flex space-x-2 border-b border-slate-100 dark:border-slate-800 pb-2 mb-4">
                        <button @click="currentIcon = 'default'" :class="currentIcon === 'default' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Default</button>
                        <button @click="currentIcon = 'bookmark'" :class="currentIcon === 'bookmark' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Bookmark</button>
                        <button @click="currentIcon = 'review'" :class="currentIcon === 'review' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-400'" class="text-xs pb-1 px-2 focus:outline-none">Review</button>
                    </div>

                    <div class="pt-2">
                        <div x-show="currentIcon === 'default'">
                            <x-empty-state title="Belum Ada Data" description="Daftar item kosong atau tidak ditemukan." />
                        </div>
                        <div x-show="currentIcon === 'bookmark'">
                            <x-empty-state icon="bookmark" title="Bookmark Kosong" description="Anda belum menyimpan ulasan atau dosen apa pun." />
                        </div>
                        <div x-show="currentIcon === 'review'">
                            <x-empty-state icon="review" title="Belum Ada Ulasan" description="Anda belum pernah memberikan penilaian ulasan pada dosen mana pun." />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
