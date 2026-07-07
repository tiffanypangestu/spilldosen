@extends('kebijakan.layout')

@section('title', 'Syarat & Ketentuan')
@section('description', 'Baca syarat dan ketentuan penggunaan platform SpillDosen AI sebelum menggunakan layanan kami.')
@section('updated_at', '01 Juli 2025')

@section('content')
    <!-- Header -->
    <div class="mb-8 pb-6 border-b border-slate-100">
        <div class="flex items-center gap-3 mb-3">
            <div class="p-2.5 rounded-xl bg-amber-50">
                <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <div>
                <h1 class="text-xl font-black text-slate-900 font-heading">Syarat &amp; Ketentuan</h1>
                <p class="text-[11px] text-slate-500 mt-0.5">Berlaku sejak 01 Juli 2025</p>
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed bg-amber-50 border border-amber-100 rounded-xl p-4">
            Dengan mengakses atau menggunakan <strong>SpillDosen AI</strong>, Anda menyatakan telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang tercantum dalam dokumen ini. Jika tidak setuju, harap hentikan penggunaan platform.
        </p>
    </div>

    <!-- Content -->
    <div class="prose max-w-none">
        <h2>1. Penerimaan Syarat</h2>
        <p>Syarat dan Ketentuan ini merupakan perjanjian yang mengikat antara Anda ("Pengguna") dan SpillDosen AI ("Platform"). Penggunaan platform berarti Anda telah menyetujui syarat ini, termasuk <a href="{{ route('kebijakan.privasi') }}">Kebijakan Privasi</a> dan <a href="{{ route('kebijakan.komunitas') }}">Panduan Komunitas</a> kami.</p>

        <h2>2. Eligibilitas Pengguna</h2>
        <p>Untuk menggunakan SpillDosen AI, Anda harus memenuhi syarat berikut:</p>
        <ul>
            <li>Berusia minimal <strong>17 tahun</strong> atau merupakan mahasiswa aktif di perguruan tinggi.</li>
            <li>Memiliki alamat email yang valid dan aktif.</li>
            <li>Tidak pernah diblokir atau dinonaktifkan dari platform sebelumnya.</li>
            <li>Memberikan informasi yang akurat dan tidak menyesatkan saat pendaftaran.</li>
        </ul>

        <h2>3. Akun Pengguna</h2>
        <p>Anda bertanggung jawab penuh atas keamanan akun Anda. Kewajiban Anda meliputi:</p>
        <ul>
            <li>Menjaga kerahasiaan kata sandi dan tidak membagikannya kepada siapapun.</li>
            <li>Segera melaporkan akses tidak sah ke akun Anda kepada kami.</li>
            <li>Tidak membuat lebih dari satu akun untuk satu individu.</li>
            <li>Tidak menggunakan akun orang lain tanpa izin.</li>
        </ul>

        <h2>4. Konten yang Diizinkan</h2>
        <p>Anda diperbolehkan untuk memposting konten yang memenuhi kriteria berikut:</p>
        <ul>
            <li>Ulasan jujur berdasarkan pengalaman pribadi sebagai mahasiswa dari dosen tersebut.</li>
            <li>Pertanyaan dan diskusi akademik yang konstruktif di forum.</li>
            <li>Informasi akurat tentang mata kuliah, jadwal, atau metode pengajaran.</li>
            <li>Kritik dan saran yang sopan serta membangun.</li>
        </ul>

        <h2>5. Konten yang Dilarang</h2>
        <p>Pengguna dilarang keras memposting atau menyebarkan konten yang:</p>
        <ul>
            <li>Mengandung pelecehan, ancaman, atau ujaran kebencian terhadap dosen atau pengguna lain.</li>
            <li>Bersifat fitnah, tidak berdasar, atau sengaja menyesatkan.</li>
            <li>Mengungkap informasi pribadi dosen tanpa izin (doxing).</li>
            <li>Mengandung materi seksual eksplisit, SARA, atau melanggar hukum Indonesia.</li>
            <li>Merupakan spam, iklan tidak sah, atau konten otomatis (bot).</li>
            <li>Melanggar hak kekayaan intelektual pihak ketiga.</li>
        </ul>

        <h2>6. Hak dan Lisensi Konten</h2>
        <p>Dengan memposting konten di SpillDosen AI, Anda memberikan kami lisensi non-eksklusif, bebas royalti, dan dapat disublisensikan untuk menggunakan, mereproduksi, dan mendistribusikan konten tersebut dalam platform. Anda tetap memegang hak kepemilikan atas konten Anda.</p>

        <h2>7. Moderasi dan Penghapusan Konten</h2>
        <p>Kami berhak menghapus konten yang melanggar Syarat & Ketentuan ini tanpa pemberitahuan sebelumnya. Pengguna dapat mengajukan banding atas keputusan penghapusan melalui formulir yang tersedia.</p>

        <h2>8. Penangguhan dan Penghentian Akun</h2>
        <p>Kami berhak menangguhkan atau menghentikan akun Anda, baik sementara maupun permanen, jika:</p>
        <ul>
            <li>Terbukti melanggar Syarat & Ketentuan atau Panduan Komunitas.</li>
            <li>Terdapat aktivitas mencurigakan atau berpotensi merugikan platform.</li>
            <li>Menerima laporan penyalahgunaan yang valid dari pengguna lain.</li>
        </ul>

        <h2>9. Penafian dan Batasan Tanggung Jawab</h2>
        <p>SpillDosen AI menyediakan platform <strong>apa adanya</strong> tanpa jaminan bahwa konten ulasan sepenuhnya akurat. Kami tidak bertanggung jawab atas:</p>
        <ul>
            <li>Kerugian yang timbul dari kepercayaan berlebihan pada ulasan pengguna.</li>
            <li>Gangguan layanan, kehilangan data, atau downtime yang tidak terduga.</li>
            <li>Tindakan atau konten yang diunggah oleh pengguna lain.</li>
        </ul>

        <h2>10. Perubahan Syarat</h2>
        <p>Kami dapat mengubah syarat ini sewaktu-waktu. Versi terbaru selalu tersedia di halaman ini. Penggunaan berkelanjutan setelah perubahan dianggap sebagai persetujuan Anda terhadap syarat yang diperbarui.</p>

        <h2>11. Hukum yang Berlaku</h2>
        <p>Syarat dan Ketentuan ini diatur oleh hukum Republik Indonesia. Segala sengketa yang timbul akan diselesaikan melalui mekanisme yang berlaku di Indonesia.</p>

        <h2>12. Hubungi Kami</h2>
        <p>Pertanyaan seputar Syarat & Ketentuan dapat diajukan melalui email: <a href="mailto:legal@spilldosen.id">legal@spilldosen.id</a></p>
    </div>
@endsection
