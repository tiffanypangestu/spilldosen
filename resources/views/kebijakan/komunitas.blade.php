@extends('kebijakan.layout')

@section('title', 'Panduan Komunitas')
@section('description', 'Panduan komunitas SpillDosen AI — aturan dan etika bersama agar platform tetap aman, jujur, dan bermanfaat.')
@section('updated_at', '01 Juli 2025')

@section('content')
    <!-- Header -->
    <div class="mb-8 pb-6 border-b border-slate-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="p-2.5 rounded-xl bg-emerald-50">
                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 font-heading">Panduan Komunitas</h1>
                <p class="text-[11px] text-slate-500 mt-0.5">Berlaku sejak 01 Juli 2025</p>
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed bg-emerald-50 border border-emerald-100 rounded-xl p-4">
            <strong>SpillDosen AI</strong> adalah ruang akademik bersama. Panduan ini memastikan setiap mahasiswa dapat berbagi dengan jujur, aman, dan saling menghormati — demi manfaat bersama seluruh komunitas kampus Indonesia.
        </p>
    </div>

    <!-- Value Pills -->
    <div class="grid grid-cols-3 gap-3 mb-8">
        <div class="bg-blue-50 border border-blue-100 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">🤝</div>
            <p class="text-[10px] font-bold text-blue-700">Saling Hormat</p>
        </div>
        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">✅</div>
            <p class="text-[10px] font-bold text-emerald-700">Jujur & Faktual</p>
        </div>
        <div class="bg-purple-50 border border-purple-100 rounded-xl p-3 text-center">
            <div class="text-lg mb-1">🔒</div>
            <p class="text-[10px] font-bold text-purple-700">Privasi Terjaga</p>
        </div>
    </div>

    <!-- Content -->
    <div class="prose max-w-none">
        <h2>1. Tujuan Panduan Komunitas</h2>
        <p>Panduan ini dibuat untuk menjaga SpillDosen AI sebagai platform yang aman, terpercaya, dan bermanfaat bagi seluruh mahasiswa. Setiap pengguna yang bergabung dengan komunitas kami setuju untuk mematuhi panduan ini.</p>

        <h2>2. Menulis Ulasan yang Baik</h2>
        <p>Ulasan yang berkualitas adalah pondasi platform ini. Berikut panduan menulis ulasan yang baik:</p>
        <ul>
            <li><strong>Berdasarkan pengalaman nyata</strong> — Hanya tulis ulasan untuk dosen yang pernah Anda ikuti kuliahnya secara langsung.</li>
            <li><strong>Spesifik dan detail</strong> — Jelaskan aspek konkret seperti metode mengajar, ketersediaan konsultasi, atau cara pemberian nilai.</li>
            <li><strong>Konstruktif</strong> — Kritik yang membangun lebih berharga daripada keluhan tanpa solusi.</li>
            <li><strong>Terkini</strong> — Sebutkan semester dan tahun ajaran agar pembaca mendapat konteks yang relevan.</li>
            <li><strong>Seimbang</strong> — Sampaikan kelebihan sekaligus kekurangan secara proporsional.</li>
        </ul>

        <h2>3. Etika Berinteraksi</h2>
        <p>Dalam forum diskusi dan kolom komentar, harap perhatikan etika berikut:</p>
        <ul>
            <li>Gunakan bahasa yang sopan dan profesional, meskipun sedang tidak setuju.</li>
            <li>Fokus pada isu akademik, bukan menyerang pribadi seseorang.</li>
            <li>Tidak menghina, merendahkan, atau melecehkan pengguna atau dosen manapun.</li>
            <li>Hindari perdebatan yang tidak produktif dan tidak ada hubungannya dengan akademik.</li>
            <li>Hargai perbedaan pendapat — pengalaman tiap mahasiswa bisa berbeda.</li>
        </ul>

        <h2>4. Yang Tidak Boleh Dilakukan</h2>
        <p>Perilaku berikut <strong>dilarang keras</strong> dan dapat mengakibatkan pemblokiran akun:</p>
        <ul>
            <li>🚫 Menyebarkan informasi palsu atau ulasan yang sengaja dibuat-buat.</li>
            <li>🚫 Mengungkap data pribadi dosen (nomor HP, alamat rumah, dll.) — <em>doxing</em>.</li>
            <li>🚫 Menulis ulasan atas nama mahasiswa lain atau menggunakan akun palsu.</li>
            <li>🚫 Melakukan kampanye terkoordinasi untuk merusak reputasi dosen tertentu.</li>
            <li>🚫 Menyebarkan konten SARA, pornografi, atau konten yang melanggar hukum.</li>
            <li>🚫 Spam, iklan tidak sah, atau promosi pihak ketiga.</li>
            <li>🚫 Mengancam, mengintimidasi, atau melakukan bullying kepada siapapun.</li>
        </ul>

        <h2>5. Privasi Dosen</h2>
        <p>Dosen adalah profesional yang berhak atas privasi mereka. Dalam ulasan Anda:</p>
        <ul>
            <li>Fokus pada perilaku dan metode mengajar di dalam konteks akademik, bukan kehidupan pribadi.</li>
            <li>Tidak diperkenankan membagikan foto dosen tanpa izin.</li>
            <li>Tidak diperkenankan mengungkap informasi sensitif yang tidak relevan dengan pengajaran.</li>
        </ul>

        <h2>6. Mode Anonim</h2>
        <p>SpillDosen AI menyediakan fitur anonim untuk melindungi mahasiswa dari potensi tekanan. Namun, fitur ini tidak boleh disalahgunakan untuk:</p>
        <ul>
            <li>Menulis konten yang melanggar panduan komunitas dengan berlindung di balik anonimitas.</li>
            <li>Melakukan serangan pribadi yang tidak berdasar.</li>
        </ul>
        <p>Perlu diketahui: meskipun nama Anda disembunyikan dari publik, sistem kami tetap mencatat identitas akun untuk keperluan investigasi pelanggaran serius.</p>

        <h2>7. Pelaporan Konten</h2>
        <p>Jika Anda menemukan konten yang melanggar panduan ini, gunakan tombol <strong>"Laporkan"</strong> yang tersedia di setiap ulasan atau komentar. Tim moderasi kami akan meninjau laporan dalam waktu <strong>1×24 jam</strong> pada hari kerja.</p>
        <p>Untuk laporan mendesak atau penyalahgunaan serius, gunakan formulir khusus di halaman <a href="{{ route('kebijakan.lapor') }}">Lapor Penyalahgunaan</a>.</p>

        <h2>8. Konsekuensi Pelanggaran</h2>
        <p>Pelanggaran terhadap panduan komunitas akan ditindak sesuai tingkat keparahannya:</p>
        <ul>
            <li><strong>Peringatan pertama</strong> — Konten dihapus, pengguna menerima notifikasi peringatan.</li>
            <li><strong>Pelanggaran berulang</strong> — Pembatasan fitur (tidak dapat membuat ulasan selama periode tertentu).</li>
            <li><strong>Pelanggaran berat</strong> — Penangguhan atau penghapusan akun secara permanen.</li>
            <li><strong>Pelanggaran pidana</strong> — Dapat dilaporkan ke pihak berwajib sesuai hukum Indonesia.</li>
        </ul>

        <h2>9. Banding atas Keputusan Moderasi</h2>
        <p>Jika Anda merasa keputusan moderasi terhadap konten Anda tidak adil, Anda dapat mengajukan banding melalui email <a href="mailto:moderasi@spilldosen.id">moderasi@spilldosen.id</a> dalam waktu 7 hari setelah keputusan dikeluarkan. Sertakan alasan dan bukti yang relevan.</p>

        <h2>10. Pembaruan Panduan</h2>
        <p>Panduan komunitas ini dapat diperbarui seiring perkembangan platform. Pengguna akan diberitahu melalui notifikasi dalam aplikasi jika terjadi perubahan signifikan.</p>
    </div>
@endsection
