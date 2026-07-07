<div class="space-y-10 max-w-7xl mx-auto pb-16">
    <!-- Breadcrumb -->
    <x-navigation.breadcrumb :items="[['label' => 'UI Kit & Blade Components']]" />

    <!-- Page Title -->
    <div>
        <h1 class="text-3xl font-black text-slate-900 dark:text-white">UI Kit & Blade Components</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Sistem komponen visual premium yang reusable untuk membangun fitur SpillDosen AI.</p>
    </div>

    <!-- 1. ALERTS SECTION -->
    <section class="space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">1. Komponen Alert (Pemberitahuan)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-alerts.alert variant="success">
                <strong>Sukses!</strong> Pengaturan profil Anda telah berhasil disimpan secara aman.
            </x-alerts.alert>
            <x-alerts.alert variant="error">
                <strong>Kesalahan!</strong> Password yang Anda masukkan tidak cocok dengan database kami.
            </x-alerts.alert>
            <x-alerts.alert variant="warning">
                <strong>Peringatan!</strong> Akun Anda belum terverifikasi. Beberapa fitur mungkin dibatasi.
            </x-alerts.alert>
            <x-alerts.alert variant="info" :autoClose="true" :duration="8000">
                <strong>Informasi!</strong> Halaman ini menunjukkan seluruh dokumentasi komponen UI (Auto-close: 8 detik).
            </x-alerts.alert>
        </div>
    </section>

    <!-- 2. BADGES & AVATARS -->
    <section class="space-y-6">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">2. Lencana & Avatar (Badges & Avatars)</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Badges -->
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800">
                <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-4">Badges</h3>
                <div class="flex flex-wrap gap-2">
                    <x-badges.badge variant="primary">Primary Badge</x-badges.badge>
                    <x-badges.badge variant="secondary">Secondary</x-badges.badge>
                    <x-badges.badge variant="success" rounded="full">Success Full</x-badges.badge>
                    <x-badges.badge variant="warning">Warning</x-badges.badge>
                    <x-badges.badge variant="danger" rounded="full">Danger</x-badges.badge>
                    <x-badges.badge variant="info">Info</x-badges.badge>
                </div>
            </div>

            <!-- Avatars -->
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800">
                <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-4">Avatars</h3>
                <div class="flex items-center space-x-6">
                    <x-avatars.avatar size="sm" name="Small Avatar" :online="true" />
                    <x-avatars.avatar size="md" name="Medium Avatar" />
                    <x-avatars.avatar size="lg" name="Large User" :online="true" />
                </div>
            </div>
        </div>
    </section>

    <!-- 3. BUTTONS SECTION -->
    <section class="space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">3. Tombol (Buttons)</h2>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 space-y-6">
            <div>
                <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-3">Varian Tombol</h3>
                <div class="flex flex-wrap gap-3">
                    <x-buttons.button variant="primary">Primary</x-buttons.button>
                    <x-buttons.button variant="secondary">Secondary</x-buttons.button>
                    <x-buttons.button variant="success">Success</x-buttons.button>
                    <x-buttons.button variant="danger">Danger</x-buttons.button>
                    <x-buttons.button variant="warning">Warning</x-buttons.button>
                    <x-buttons.button variant="info">Info</x-buttons.button>
                    <x-buttons.button variant="outline">Outline</x-buttons.button>
                    <x-buttons.button variant="ghost">Ghost</x-buttons.button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <!-- Sizes -->
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-3">Ukuran</h3>
                    <div class="flex flex-col space-y-2 items-start">
                        <x-buttons.button size="xs">Extra Small (xs)</x-buttons.button>
                        <x-buttons.button size="sm">Small (sm)</x-buttons.button>
                        <x-buttons.button size="md">Medium (md)</x-buttons.button>
                        <x-buttons.button size="lg">Large (lg)</x-buttons.button>
                    </div>
                </div>

                <!-- States -->
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-3">States</h3>
                    <div class="flex flex-col space-y-2 items-start">
                        <x-buttons.button :disabled="true">Disabled Button</x-buttons.button>
                        <x-buttons.button :loading="true">Loading State</x-buttons.button>
                    </div>
                </div>

                <!-- Icons -->
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-400 tracking-wider mb-3">Dengan Icon</h3>
                    <div class="flex flex-col space-y-2 items-start">
                        <x-buttons.button variant="success" iconLeft="<svg class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M5 13l4 4L19 7' /></svg>">
                            Icon Kiri
                        </x-buttons.button>
                        <x-buttons.button variant="primary" iconRight="<svg class='h-4 w-4' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M14 5l7 7m0 0l-7 7m7-7H3' /></svg>">
                            Icon Kanan
                        </x-buttons.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. FORMS & INPUTS SECTION -->
    <section class="space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">4. Formulir & Input (Form Fields)</h2>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800">
            <form class="space-y-6" onsubmit="event.preventDefault();">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Text Input -->
                    <x-forms.input 
                        label="Nama Pengguna (Username)" 
                        name="demo_username" 
                        placeholder="johndoe" 
                        required="true"
                        helper="Hanya boleh menggunakan kombinasi huruf dan angka."
                    />

                    <!-- Password with Toggle -->
                    <x-forms.password 
                        label="Password Baru" 
                        name="demo_password" 
                        required="true"
                        helper="Minimal 8 karakter berisi angka dan huruf kapital."
                    />

                    <!-- Select Option -->
                    <x-forms.select 
                        label="Pilih Fakultas Anda" 
                        name="demo_fakultas"
                        placeholder="Pilih salah satu fakultas"
                        :options="['1' => 'Fakultas MIPA', '2' => 'Fakultas Teknik', '3' => 'Fakultas Kedokteran']"
                    />

                    <!-- Date picker -->
                    <x-forms.input 
                        label="Tanggal Lahir" 
                        name="demo_dob" 
                        type="date"
                    />
                </div>

                <!-- Textarea -->
                <x-forms.textarea 
                    label="Biografi Singkat" 
                    name="demo_bio" 
                    placeholder="Tuliskan bio atau motto hidup Anda di sini..."
                    rows="3"
                />

                <!-- Checkbox & Switches -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <x-forms.checkbox 
                        label="Saya menyetujui Syarat dan Ketentuan penggunaan SpillDosen AI" 
                        name="demo_terms" 
                        helper="Centang untuk menyetujui regulasi akademik platform."
                    />

                    <x-forms.switch 
                        label="Mode Malam Otomatis" 
                        name="demo_dark_mode" 
                        checked="true"
                        helper="Sesuaikan kecerahan layar dengan pengaturan sistem."
                    />
                </div>

                <!-- Upload Section -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-slate-100 dark:border-slate-850">
                    <x-forms.file 
                        label="Unduh Log Aktivitas" 
                        name="demo_log_file" 
                        helper="Seret file CSV log ulasan di sini."
                    />

                    <x-forms.image-upload 
                        label="Foto Profil Utama" 
                        name="demo_avatar_upload" 
                        helper="Unggah foto wajah berukuran rasio 1:1."
                    />
                </div>
            </form>
        </div>
    </section>

    <!-- 5. CARDS & STATISTICS SECTION -->
    <section class="space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">5. Komponen Card & Statistik</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Stat Card 1 -->
            <x-cards.stat-card 
                title="Total Dosen Terdaftar" 
                value="2,481" 
                growth="12.4"
                icon="<svg class='h-6 w-6' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z' /></svg>"
            />

            <!-- Stat Card 2 -->
            <x-cards.stat-card 
                title="Ulasan Umpan Balik" 
                value="14,890" 
                growth="8.2"
                icon="<svg class='h-6 w-6' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.907c.961 0 1.36 1.243.58 1.8L16.037 12.8a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.385-1.8.58-1.8h4.907a1 1 0 00.95-.69l1.519-4.674z' /></svg>"
            />

            <!-- Stat Card 3 (Negative growth) -->
            <x-cards.stat-card 
                title="Pelanggaran Moderasi" 
                value="24" 
                growth="-15.5"
                icon="<svg class='h-6 w-6' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z' /></svg>"
            />
        </div>
    </section>

    <!-- 6. MODALS & POPUPS SECTION -->
    <section class="space-y-4" x-data="{}">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">6. Komponen Modal</h2>
        <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-200 dark:border-slate-800 flex flex-wrap gap-4">
            <!-- Modal Triggers -->
            <x-buttons.button variant="primary" @click="$dispatch('open-modal', 'demo-small')">
                Open Small Modal
            </x-buttons.button>

            <x-buttons.button variant="success" @click="$dispatch('open-modal', 'demo-large')">
                Open Large Modal
            </x-buttons.button>

            <!-- Small Modal Container -->
            <x-modals.modal name="demo-small" title="Konfirmasi Tindakan" size="sm">
                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400 mb-6">
                    Apakah Anda yakin ingin memproses data ulasan ini ke server? Tindakan ini akan segera dipublikasikan.
                </p>
                <div class="flex justify-end space-x-3">
                    <x-buttons.button variant="outline" size="sm" @click="$dispatch('close-modal', 'demo-small')">Batal</x-buttons.button>
                    <x-buttons.button variant="primary" size="sm" @click="$dispatch('close-modal', 'demo-small')">Yakin, Kirim</x-buttons.button>
                </div>
            </x-modals.modal>

            <!-- Large Modal Container -->
            <x-modals.modal name="demo-large" title="Form Tambah Fakultas Baru" size="lg">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <x-forms.input label="Nama Fakultas" name="modal_fak_name" required="true" />
                        <x-forms.input label="Singkatan" name="modal_fak_abbr" />
                    </div>
                    <x-forms.textarea label="Deskripsi Fakultas" name="modal_fak_desc" rows="3" />
                    <div class="flex justify-end space-x-3 pt-4 border-t dark:border-slate-800">
                        <x-buttons.button variant="outline" size="sm" @click="$dispatch('close-modal', 'demo-large')">Batal</x-buttons.button>
                        <x-buttons.button variant="success" size="sm" @click="$dispatch('close-modal', 'demo-large')">Simpan Fakultas</x-buttons.button>
                    </div>
                </div>
            </x-modals.modal>
        </div>
    </section>

    <!-- 7. TABLES SECTION -->
    <section class="space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-450 border-b pb-2 dark:border-slate-800">7. Komponen Tabel (Data Tables)</h2>
        
        <!-- Table displaying items -->
        <x-tables.table :headers="['Nama Dosen', 'Fakultas', 'Status Keaktifan', 'Rating Rata-rata', 'Aksi']">
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-850/50 transition-colors">
                <td class="px-5 py-4 font-semibold text-xs text-slate-900 dark:text-white">Prof. Dr. Ir. Budi Rahardjo</td>
                <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400">Teknik Elektro & Informatika</td>
                <td class="px-5 py-4 text-xs">
                    <x-badges.badge variant="success">Aktif</x-badges.badge>
                </td>
                <td class="px-5 py-4 text-xs font-bold text-amber-500">★ 4.8 / 5.0</td>
                <td class="px-5 py-4 text-xs">
                    <x-buttons.button variant="outline" size="xs">Detail</x-buttons.button>
                </td>
            </tr>
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-850/50 transition-colors">
                <td class="px-5 py-4 font-semibold text-xs text-slate-900 dark:text-white">Dr. Rini Lestari, M.Si.</td>
                <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400">Matematika & IPA</td>
                <td class="px-5 py-4 text-xs">
                    <x-badges.badge variant="success">Aktif</x-badges.badge>
                </td>
                <td class="px-5 py-4 text-xs font-bold text-amber-500">★ 4.5 / 5.0</td>
                <td class="px-5 py-4 text-xs">
                    <x-buttons.button variant="outline" size="xs">Detail</x-buttons.button>
                </td>
            </tr>
            <tr class="hover:bg-slate-50 dark:hover:bg-slate-850/50 transition-colors">
                <td class="px-5 py-4 font-semibold text-xs text-slate-900 dark:text-white">Ir. Hendra Wijaya, M.T.</td>
                <td class="px-5 py-4 text-xs text-slate-500 dark:text-slate-400">Teknik Mesin</td>
                <td class="px-5 py-4 text-xs">
                    <x-badges.badge variant="danger">Cuti Akademik</x-badges.badge>
                </td>
                <td class="px-5 py-4 text-xs font-bold text-amber-500">★ 3.9 / 5.0</td>
                <td class="px-5 py-4 text-xs">
                    <x-buttons.button variant="outline" size="xs">Detail</x-buttons.button>
                </td>
            </tr>
        </x-tables.table>
    </section>
</div>
