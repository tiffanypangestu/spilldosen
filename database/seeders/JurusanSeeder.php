<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusanMap = [
            'Fakultas Ilmu Komputer' => [
                ['nama' => 'Ilmu Komputer', 'deskripsi' => 'Program studi yang mempelajari teori komputasi, algoritma, rekayasa perangkat lunak, dan kecerdasan buatan.'],
                ['nama' => 'Sistem Informasi', 'deskripsi' => 'Program studi yang menjembatani bisnis dan teknologi informasi, fokus pada analisis sistem dan manajemen IT.'],
                ['nama' => 'Teknologi Informasi', 'deskripsi' => 'Program studi praktis mengenai infrastruktur IT, jaringan komputer, keamanan siber, dan administrasi sistem.'],
            ],
            'Fakultas Teknik' => [
                ['nama' => 'Teknik Sipil', 'deskripsi' => 'Program studi rekayasa infrastruktur, perancangan gedung, jalan, jembatan, dan pengelolaan lingkungan.'],
                ['nama' => 'Teknik Mesin', 'deskripsi' => 'Program studi tentang konversi energi, mekanika material, manufaktur, dan robotika industri.'],
                ['nama' => 'Teknik Elektro', 'deskripsi' => 'Program studi yang berfokus pada sistem tenaga listrik, elektronika, telekomunikasi, dan kendali otomatis.'],
                ['nama' => 'Teknik Kimia', 'deskripsi' => 'Program studi tentang perancangan pabrik kimia, proses industri, bioteknologi, dan material maju.'],
                ['nama' => 'Teknik Industri', 'deskripsi' => 'Program studi optimasi sistem integral yang melibatkan manusia, mesin, material, informasi, dan energi.'],
            ],
            'Fakultas Kedokteran' => [
                ['nama' => 'Kedokteran', 'deskripsi' => 'Program pendidikan dokter umum yang mempelajari anatomi, fisiologi, farmakologi, dan diagnosis penyakit.'],
                ['nama' => 'Ilmu Keperawatan', 'deskripsi' => 'Program studi asuhan keperawatan profesional, manajemen kesehatan, dan etika keperawatan.'],
                ['nama' => 'Ilmu Gizi', 'deskripsi' => 'Program studi tentang nutrisi manusia, dietetika, kesehatan masyarakat, dan ketahanan pangan.'],
            ],
            'Fakultas Ekonomi dan Bisnis' => [
                ['nama' => 'Manajemen', 'deskripsi' => 'Program studi manajemen bisnis, pemasaran, keuangan, sumber daya manusia, dan kewirausahaan.'],
                ['nama' => 'Akuntansi', 'deskripsi' => 'Program studi pelaporan keuangan, perpajakan, pengauditan, akuntansi manajemen, dan analisis investasi.'],
                ['nama' => 'Ilmu Ekonomi', 'deskripsi' => 'Program studi tentang makroekonomi, mikroekonomi, ekonomi pembangunan, dan kebijakan publik.'],
            ],
            'Fakultas Hukum' => [
                ['nama' => 'Ilmu Hukum', 'deskripsi' => 'Program studi komprehensif tentang hukum perdata, pidana, tata negara, administrasi negara, dan hukum internasional.'],
            ],
            'Fakultas Matematika dan Ilmu Pengetahuan Alam' => [
                ['nama' => 'Matematika', 'deskripsi' => 'Program studi matematika murni dan terapan, statistika, pemodelan matematika, dan aktuaria.'],
                ['nama' => 'Fisika', 'deskripsi' => 'Program studi fisika teoretis, material, elektronika instrumentasi, dan geofisika.'],
                ['nama' => 'Kimia', 'deskripsi' => 'Program studi kimia analitik, organik, anorganik, fisik, dan biokimia.'],
                ['nama' => 'Biologi', 'deskripsi' => 'Program studi tentang keanekaragaman hayati, ekologi, genetika, mikrobiologi, dan fisiologi.'],
            ],
            'Fakultas Ilmu Sosial dan Ilmu Politik' => [
                ['nama' => 'Ilmu Komunikasi', 'deskripsi' => 'Program studi jurnalistik, hubungan masyarakat (PR), penyiaran, dan komunikasi strategis.'],
                ['nama' => 'Ilmu Politik', 'deskripsi' => 'Program studi sistem politik, dinamika kekuasaan, pemerintahan, dan pemikiran politik.'],
                ['nama' => 'Sosiologi', 'deskripsi' => 'Program studi perubahan sosial, interaksi masyarakat, masalah sosial, dan metode penelitian sosial.'],
                ['nama' => 'Hubungan Internasional', 'deskripsi' => 'Program studi diplomasi, politik dunia, organisasi internasional, dan ekonomi politik global.'],
            ],
            'Fakultas Psikologi' => [
                ['nama' => 'Psikologi', 'deskripsi' => 'Program studi komprehensif mengenai perilaku manusia, psikologi klinis, pendidikan, sosial, dan industri.'],
            ],
            'Fakultas Ilmu Budaya' => [
                ['nama' => 'Sastra Indonesia', 'deskripsi' => 'Program studi bahasa dan kesusastraan Indonesia, linguistik, dan filologi.'],
                ['nama' => 'Sejarah', 'deskripsi' => 'Program studi metodologi sejarah, historiografi Indonesia, Asia, dan dunia.'],
                ['nama' => 'Sastra Inggris', 'deskripsi' => 'Program studi bahasa, sastra, kebudayaan Inggris/Amerika, dan penerjemahan.'],
            ],
        ];

        foreach ($jurusanMap as $fakultasNama => $jurusans) {
            $fakultas = Fakultas::where('nama', $fakultasNama)->first();

            if ($fakultas) {
                foreach ($jurusans as $j) {
                    Jurusan::create([
                        'fakultas_id' => $fakultas->id,
                        'nama' => $j['nama'],
                        'slug' => Str::slug($j['nama']),
                        'deskripsi' => $j['deskripsi'],
                        'status' => 'active',
                    ]);
                }
            }
        }
    }
}
