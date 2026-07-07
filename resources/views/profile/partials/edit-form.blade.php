<div class="space-y-8 max-w-4xl mx-auto">
    <!-- breadcrumb section -->
    <x-breadcrumb :items="[['label' => 'Profil', 'url' => '#'], ['label' => 'Pengaturan Profil']]" />

    <!-- Title Header -->
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Pengaturan Profil</h1>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perbarui foto profil, biodata akademik, dan kata sandi Anda.</p>
    </div>

    <!-- Error Banner -->
    @if($errors->any())
        <div class="p-4 bg-rose-50 dark:bg-rose-950/30 text-rose-600 dark:text-rose-400 rounded-xl text-xs font-semibold">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Profile Details Form Card -->
    <div class="bg-white dark:bg-slate-900 shadow-sm border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sm:p-8">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-400 border-b border-slate-100 dark:border-slate-800 pb-3 mb-6">Informasi Personal & Akademik</h2>
        
        <form method="POST" action="/profile" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PATCH')

            <!-- Photo Upload Area -->
            <div class="flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <div class="relative">
                    @if($user->foto_profil)
                        <img id="preview-avatar" class="h-24 w-24 rounded-full object-cover border-4 border-primary-50 dark:border-slate-850" src="{{ asset('storage/' . $user->foto_profil) }}" alt="{{ $user->nama }}">
                    @else
                        <div id="preview-avatar-placeholder" class="h-24 w-24 rounded-full bg-primary-100 dark:bg-slate-800 text-primary-700 dark:text-primary-400 flex items-center justify-center font-bold text-2xl uppercase border-4 border-primary-50 dark:border-slate-850">
                            {{ substr($user->nama, 0, 2) }}
                        </div>
                    @endif
                </div>
                <div class="text-center sm:text-left">
                    <label class="block text-xs font-semibold text-slate-700 dark:text-slate-300">Foto Profil</label>
                    <p class="text-[10px] text-slate-500 dark:text-slate-500 mb-3">Format PNG, JPG, JPEG, atau WEBP. Maksimum 2MB.</p>
                    <input 
                        type="file" 
                        name="foto" 
                        id="foto" 
                        accept="image/*"
                        class="block w-full text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 dark:file:bg-slate-800 dark:file:text-primary-450 hover:file:bg-primary-100 dark:hover:file:bg-slate-750 cursor-pointer"
                    >
                </div>
            </div>

            <!-- Form Fields Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div>
                    <label for="nama" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Username -->
                <div>
                    <label for="username" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Username</label>
                    <input type="text" name="username" id="username" value="{{ old('username', $user->username) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- NPM -->
                <div>
                    <label for="npm" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">NPM / NIM</label>
                    <input type="text" name="npm" id="npm" value="{{ old('npm', $user->profile->npm ?? '') }}" placeholder="Contoh: 140810230001" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Angkatan -->
                <div>
                    <label for="angkatan" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Angkatan</label>
                    <input type="number" name="angkatan" id="angkatan" value="{{ old('angkatan', $user->profile->angkatan ?? '') }}" placeholder="Contoh: 2023" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Nomor HP -->
                <div>
                    <label for="nomor_hp" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Nomor HP</label>
                    <input type="text" name="nomor_hp" id="nomor_hp" value="{{ old('nomor_hp', $user->profile->nomor_hp ?? '') }}" placeholder="081234567890" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Fakultas -->
                <div>
                    <label for="fakultas_id" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Fakultas</label>
                    <select name="fakultas_id" id="fakultas_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                        <option value="">Pilih Fakultas</option>
                        @foreach($fakultas as $fak)
                            <option value="{{ $fak->id }}" {{ old('fakultas_id', $user->profile->fakultas_id ?? '') == $fak->id ? 'selected' : '' }}>{{ $fak->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jurusan -->
                <div>
                    <label for="jurusan_id" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Jurusan</label>
                    <select name="jurusan_id" id="jurusan_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                        <option value="">Pilih Jurusan</option>
                        @foreach($jurusans as $jur)
                            <option value="{{ $jur->id }}" {{ old('jurusan_id', $user->profile->jurusan_id ?? '') == $jur->id ? 'selected' : '' }}>{{ $jur->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Bio -->
            <div>
                <label for="bio" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Biodata / Motto</label>
                <textarea name="bio" id="bio" rows="3" placeholder="Tuliskan biodata singkat atau motto Anda..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">{{ old('bio', $user->profile->bio ?? '') }}</textarea>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="py-2.5 px-6 border border-transparent rounded-xl text-xs font-bold text-white bg-primary-600 hover:bg-primary-700 focus:outline-none transition-colors">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Password Form Card -->
    <div class="bg-white dark:bg-slate-900 shadow-sm border border-slate-200 dark:border-slate-800 rounded-2xl p-6 sm:p-8">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-450 dark:text-slate-400 border-b border-slate-100 dark:border-slate-800 pb-3 mb-6">Ubah Kata Sandi</h2>

        <form method="POST" action="/profile/password" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Current Password -->
                <div>
                    <label for="current_password" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- New Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Password Baru</label>
                    <input type="password" name="password" id="password" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>

                <!-- Confirm New Password -->
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="••••••••" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 text-sm">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="py-2.5 px-6 border border-transparent rounded-xl text-xs font-bold text-white bg-primary-600 hover:bg-primary-700 focus:outline-none transition-colors">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

    <!-- Danger Zone Card -->
    <div class="bg-white dark:bg-slate-900 shadow-sm border border-red-200 dark:border-red-950 rounded-2xl p-6 sm:p-8">
        <h2 class="text-sm font-bold uppercase tracking-wider text-red-650 dark:text-red-400 border-b border-red-50 dark:border-red-950 pb-3 mb-6">Danger Zone (Zona Bahaya)</h2>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center space-y-4 sm:space-y-0">
            <div>
                <h3 class="text-sm font-bold text-slate-800 dark:text-white">Hapus Akun Permanen</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Setelah dihapus, seluruh data ulasan, profil, dan riwayat akademik Anda tidak dapat dipulihkan.</p>
            </div>

            <!-- Delete Trigger -->
            <div x-data="{ open: false }">
                <button @click="open = true" type="button" class="py-2.5 px-5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition-colors">
                    Hapus Akun
                </button>

                <!-- Modal Confirmation -->
                <div x-show="open" class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" x-cloak>
                    <div @click="open = false" class="fixed inset-0 bg-slate-650/80 backdrop-blur-sm transition-opacity"></div>

                    <div class="bg-white dark:bg-slate-900 rounded-2xl overflow-hidden shadow-xl transform transition-all max-w-md w-full p-6 border border-slate-100 dark:border-slate-850 relative z-10">
                        <div class="text-center sm:text-left">
                            <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-2">Apakah Anda sangat yakin?</h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mb-6">Masukkan password akun Anda untuk mengonfirmasi penghapusan permanen ini.</p>
                            
                            <form method="POST" action="/profile">
                                @csrf
                                @method('DELETE')

                                <div class="mb-5">
                                    <input 
                                        type="password" 
                                        name="delete_password" 
                                        required 
                                        placeholder="Ketik password Anda"
                                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                                    >
                                </div>

                                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3 justify-end">
                                    <button @click="open = false" type="button" class="px-4 py-2.5 border border-slate-200 dark:border-slate-800 rounded-xl text-xs font-semibold text-slate-600 dark:text-slate-450 hover:bg-slate-50 dark:hover:bg-slate-800/50">Batal</button>
                                    <button type="submit" class="px-4 py-2.5 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold">Hapus Sekarang</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
