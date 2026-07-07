@extends('kebijakan.layout')

@section('title', 'Kebijakan Privasi')
@section('description', 'Pelajari bagaimana SpillDosen AI mengumpulkan, menggunakan, dan melindungi data pribadi Anda.')
@section('updated_at', '01 Juli 2025')

@section('content')
    <!-- Header -->
    <div class="mb-8 pb-6 border-b border-slate-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="p-2.5 rounded-xl bg-primary-50">
                <svg class="h-5 w-5 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 font-heading">Kebijakan Privasi</h1>
                <p class="text-[11px] text-slate-500 mt-0.5">Berlaku sejak 01 Juli 2025</p>
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed bg-blue-50 border border-blue-100 rounded-xl p-4">
            Privasi Anda adalah prioritas kami. Dokumen ini menjelaskan secara transparan bagaimana <strong>SpillDosen AI</strong> mengumpulkan, menggunakan, menyimpan, dan melindungi data pribadi Anda saat menggunakan platform kami.
        </p>
    </div>

    <!-- Content -->
    <div class="prose max-w-none">
        <h2>1. Informasi yang Kami Kumpulkan</h2>
        <p>Kami mengumpulkan berbagai jenis informasi untuk memberikan dan meningkatkan layanan kami kepada Anda:</p>
        <ul>
            <li><strong>Informasi Akun:</strong> Nama lengkap, alamat email, NIM, nama institusi, dan kata sandi terenkripsi yang Anda berikan saat mendaftar.</li>
            <li><strong>Informasi Profil:</strong> Foto profil, program studi, angkatan, dan preferensi pribadi yang Anda tambahkan secara sukarela.</li>
            <li><strong>Data Penggunaan:</strong> Dosen yang Anda cari, ulasan yang Anda tulis, bookmark yang Anda simpan, dan interaksi dalam forum diskusi.</li>
            <li><strong>Data Teknis:</strong> Alamat IP, jenis browser, sistem operasi, dan data log akses untuk tujuan keamanan dan debugging.</li>
        </ul>

        <h2>2. Cara Kami Menggunakan Informasi Anda</h2>
        <p>Informasi yang kami kumpulkan digunakan untuk tujuan-tujuan berikut:</p>
        <ul>
            <li>Menyediakan, memelihara, dan meningkatkan fitur platform SpillDosen AI.</li>
            <li>Memproses dan menampilkan ulasan dosen yang Anda kirimkan.</li>
            <li>Mengirimkan notifikasi terkait akun, balasan diskusi, dan pembaruan platform.</li>
            <li>Mendeteksi dan mencegah aktivitas yang melanggar aturan atau berbahaya.</li>
            <li>Menganalisis tren penggunaan secara anonim untuk pengembangan fitur baru.</li>
            <li>Memenuhi kewajiban hukum yang berlaku di Indonesia.</li>
        </ul>

        <h2>3. Berbagi Informasi dengan Pihak Ketiga</h2>
        <p>Kami <strong>tidak menjual</strong> data pribadi Anda kepada pihak ketiga. Kami hanya berbagi data dalam kondisi berikut:</p>
        <ul>
            <li><strong>Penyedia layanan teknis</strong> yang membantu operasional platform (hosting, email, dll.) dengan perjanjian kerahasiaan.</li>
            <li><strong>Penegak hukum</strong> jika diwajibkan oleh putusan pengadilan atau peraturan perundang-undangan yang berlaku.</li>
            <li><strong>Dalam bentuk anonim</strong> untuk keperluan riset akademik tanpa dapat mengidentifikasi individu tertentu.</li>
        </ul>

        <h2>4. Keamanan Data</h2>
        <p>Kami menerapkan langkah-langkah keamanan industri standar untuk melindungi data Anda:</p>
        <ul>
            <li>Enkripsi kata sandi menggunakan algoritma <strong>bcrypt</strong>.</li>
            <li>Koneksi terenkripsi dengan protokol <strong>HTTPS/TLS</strong>.</li>
            <li>Pemantauan aktivitas mencurigakan secara berkala.</li>
            <li>Akses data dibatasi hanya untuk personel yang berwenang.</li>
        </ul>

        <h2>5. Hak-Hak Anda</h2>
        <p>Sebagai pengguna, Anda memiliki hak berikut terhadap data pribadi Anda:</p>
        <ul>
            <li><strong>Akses:</strong> Melihat data pribadi yang kami simpan tentang Anda melalui halaman pengaturan akun.</li>
            <li><strong>Koreksi:</strong> Memperbarui atau memperbaiki informasi yang tidak akurat kapan saja.</li>
            <li><strong>Penghapusan:</strong> Meminta penghapusan akun dan seluruh data terkait Anda.</li>
            <li><strong>Portabilitas:</strong> Meminta ekspor data Anda dalam format yang dapat dibaca mesin.</li>
            <li><strong>Keberatan:</strong> Menolak pemrosesan data untuk tujuan pemasaran atau analitik tertentu.</li>
        </ul>

        <h2>6. Cookie dan Teknologi Pelacakan</h2>
        <p>Kami menggunakan cookie sesi untuk menjaga status login Anda dan cookie preferensi untuk menyimpan pengaturan tampilan. Anda dapat menonaktifkan cookie melalui pengaturan browser, namun beberapa fitur mungkin tidak berfungsi dengan optimal.</p>

        <h2>7. Retensi Data</h2>
        <p>Data Anda disimpan selama akun masih aktif. Jika Anda menghapus akun, data pribadi identifikasi akan dihapus dalam waktu <strong>30 hari</strong>, kecuali data yang diwajibkan oleh hukum untuk disimpan lebih lama.</p>

        <h2>8. Perubahan Kebijakan</h2>
        <p>Kami dapat memperbarui kebijakan ini sewaktu-waktu. Perubahan signifikan akan diberitahukan melalui email atau notifikasi dalam aplikasi. Penggunaan berkelanjutan setelah perubahan dianggap sebagai persetujuan Anda.</p>

        <h2>9. Hubungi Kami</h2>
        <p>Untuk pertanyaan terkait privasi atau permintaan terkait data Anda, silakan hubungi kami melalui:</p>
        <ul>
            <li>Email: <a href="mailto:privasi@spilldosen.id">privasi@spilldosen.id</a></li>
            <li>Formulir pelaporan: <a href="{{ route('kebijakan.lapor') }}">Lapor Penyalahgunaan</a></li>
        </ul>
    </div>
@endsection
