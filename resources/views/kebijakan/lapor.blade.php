@extends('kebijakan.layout')

@section('title', 'Lapor Penyalahgunaan')
@section('description', 'Laporkan konten, akun, atau perilaku yang melanggar kebijakan SpillDosen AI melalui formulir resmi kami.')
@section('updated_at', '01 Juli 2025')

@section('content')
    <!-- Header -->
    <div class="mb-8 pb-6 border-b border-slate-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="p-2.5 rounded-xl bg-red-50">
                <svg class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 font-heading">Lapor Penyalahgunaan</h1>
                <p class="text-[11px] text-slate-500 mt-0.5">Tim kami merespons dalam 1×24 jam kerja</p>
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed bg-red-50 border border-red-100 rounded-xl p-4">
            Jika Anda menemukan konten yang melanggar <a href="{{ route('kebijakan.komunitas') }}" class="text-primary-600 underline">Panduan Komunitas</a> atau <a href="{{ route('kebijakan.syarat') }}" class="text-primary-600 underline">Syarat & Ketentuan</a> kami, harap laporkan melalui formulir di bawah ini. Seluruh laporan ditangani dengan serius dan dijaga kerahasiaannya.
        </p>
    </div>

    <!-- Response Time Info -->
    <div class="grid grid-cols-3 gap-3 mb-8">
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">⚡</div>
            <p class="text-[10px] font-bold text-slate-700">Respons Cepat</p>
            <p class="text-[9px] text-slate-500 mt-0.5">1×24 jam kerja</p>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">🔒</div>
            <p class="text-[10px] font-bold text-slate-700">Rahasia</p>
            <p class="text-[9px] text-slate-500 mt-0.5">Identitas terlindungi</p>
        </div>
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">✅</div>
            <p class="text-[10px] font-bold text-slate-700">Ditindaklanjuti</p>
            <p class="text-[9px] text-slate-500 mt-0.5">Setiap laporan valid</p>
        </div>
    </div>

    <!-- Report Form -->
    <div x-data="{ submitted: false, kategori: '' }">
        <!-- Success State -->
        <div x-show="submitted" x-transition class="bg-emerald-50 border border-emerald-200 rounded-2xl p-8 text-center" style="display: none;">
            <div class="text-4xl mb-3">✅</div>
            <h3 class="text-sm font-bold text-emerald-800 mb-2">Laporan Berhasil Dikirim!</h3>
            <p class="text-xs text-emerald-700 leading-relaxed">Terima kasih telah membantu menjaga kualitas komunitas SpillDosen AI. Tim kami akan meninjau laporan Anda dan mengambil tindakan yang diperlukan.</p>
            <button @click="submitted = false" class="mt-4 px-5 py-2 text-xs font-bold bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 transition-colors">
                Kirim Laporan Lain
            </button>
        </div>

        <!-- Form State -->
        <form x-show="!submitted" @submit.prevent="submitted = true" class="space-y-5">
            <!-- Kategori Laporan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Kategori Laporan <span class="text-red-500">*</span>
                </label>
                <select
                    x-model="kategori"
                    required
                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                >
                    <option value="">— Pilih kategori —</option>
                    <option value="ulasan_palsu">Ulasan Palsu / Tidak Jujur</option>
                    <option value="pelecehan">Pelecehan atau Intimidasi</option>
                    <option value="fitnah">Fitnah atau Pencemaran Nama Baik</option>
                    <option value="doxing">Doxing (Penyebaran Data Pribadi)</option>
                    <option value="spam">Spam atau Konten Tidak Relevan</option>
                    <option value="sara">Konten SARA atau Ujaran Kebencian</option>
                    <option value="akun_palsu">Akun Palsu atau Peniruan Identitas</option>
                    <option value="bug">Bug / Masalah Teknis Platform</option>
                    <option value="lainnya">Lainnya</option>
                </select>
            </div>

            <!-- URL / Lokasi Konten -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    URL / Lokasi Konten yang Dilaporkan
                </label>
                <input
                    type="url"
                    placeholder="https://spilldosen.id/dosen/..."
                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                >
                <p class="text-[10px] text-slate-400 mt-1">Opsional — salin URL halaman yang bermasalah</p>
            </div>

            <!-- Nama Pengguna -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Nama Pengguna / Dosen yang Dilaporkan
                </label>
                <input
                    type="text"
                    placeholder="mis. @username atau nama dosen"
                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                >
            </div>

            <!-- Detail Laporan -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Detail Laporan <span class="text-red-500">*</span>
                </label>
                <textarea
                    required
                    rows="5"
                    placeholder="Jelaskan secara detail apa yang Anda temukan, mengapa dianggap melanggar, dan kapan hal ini terjadi. Semakin detail, semakin cepat tim kami dapat menangani."
                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all resize-none"
                ></textarea>
            </div>

            <!-- Email Pelapor -->
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">
                    Email Anda (untuk tindak lanjut)
                </label>
                <input
                    type="email"
                    placeholder="email@kampus.ac.id"
                    class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition-all"
                >
                <p class="text-[10px] text-slate-400 mt-1">Opsional — kami gunakan hanya untuk mengabari hasil penanganan laporan Anda</p>
            </div>

            <!-- Disclaimer -->
            <div class="bg-amber-50 border border-amber-100 rounded-xl p-4">
                <p class="text-[10px] text-amber-700 leading-relaxed">
                    ⚠️ <strong>Perhatian:</strong> Laporan palsu atau penyalahgunaan formulir ini dapat mengakibatkan pemblokiran akun Anda. Pastikan laporan yang Anda ajukan berdasarkan fakta nyata.
                </p>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full py-3 text-sm font-bold text-white bg-gradient-to-r from-red-500 to-rose-600 hover:from-red-400 hover:to-rose-500 rounded-xl shadow-md shadow-red-500/20 transition-all duration-200 hover:-translate-y-0.5"
            >
                🚨 Kirim Laporan
            </button>
        </form>
    </div>

    <!-- Divider -->
    <div class="border-t border-slate-100 mt-8 pt-6">
        <div class="prose max-w-none">
            <h2>Cara Lain Menghubungi Kami</h2>
            <p>Selain formulir di atas, Anda juga dapat melaporkan melalui:</p>
            <ul>
                <li><strong>Email moderasi:</strong> <a href="mailto:moderasi@spilldosen.id">moderasi@spilldosen.id</a></li>
                <li><strong>Email darurat (kasus serius):</strong> <a href="mailto:urgent@spilldosen.id">urgent@spilldosen.id</a></li>
                <li><strong>Tombol "Laporkan"</strong> yang tersedia langsung di setiap ulasan dan profil dosen di platform.</li>
            </ul>

            <h2>Yang Terjadi Setelah Laporan Dikirim</h2>
            <ul>
                <li><strong>Konfirmasi:</strong> Anda akan menerima konfirmasi otomatis jika menyertakan email.</li>
                <li><strong>Peninjauan:</strong> Tim moderasi kami meninjau laporan dalam 1×24 jam kerja.</li>
                <li><strong>Tindakan:</strong> Konten yang melanggar akan dihapus, dan akun pelanggar dapat diblokir.</li>
                <li><strong>Notifikasi:</strong> Kami akan menginformasikan hasil penanganan jika Anda menyertakan email.</li>
            </ul>
        </div>
    </div>
@endsection
