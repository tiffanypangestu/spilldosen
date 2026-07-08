<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departments = [
            [
                'fakultas_slug' => 'sekolah-teknik-elektro-dan-informatika-itb',
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika',
                'deskripsi' => 'Program studi yang mempelajari desain, pengembangan, dan aplikasi sistem perangkat lunak dan teknologi informasi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'sekolah-teknik-elektro-dan-informatika-itb',
                'nama' => 'Teknik Elektro',
                'slug' => 'teknik-elektro',
                'deskripsi' => 'Program studi yang fokus pada sistem tenaga listrik, elektronika, dan teknologi komunikasi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'sekolah-teknik-elektro-dan-informatika-itb',
                'nama' => 'Sistem dan Teknologi Informasi',
                'slug' => 'sistem-dan-teknologi-informasi',
                'deskripsi' => 'Program studi yang menggabungkan ilmu komputer, manajemen informasi, dan sistem bisnis berbasis teknologi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'sekolah-teknik-sipil-dan-perencanaan-itb',
                'nama' => 'Teknik Sipil',
                'slug' => 'teknik-sipil',
                'deskripsi' => 'Program studi yang mengkaji perencanaan, konstruksi, dan pemeliharaan infrastruktur teknis.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'sekolah-teknik-sipil-dan-perencanaan-itb',
                'nama' => 'Teknik Lingkungan',
                'slug' => 'teknik-lingkungan',
                'deskripsi' => 'Program studi yang mempelajari konservasi sumber daya alam, pengelolaan air, dan pengolahan limbah.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'sekolah-ilmu-dan-teknologi-hayati-itb',
                'nama' => 'Bioteknologi',
                'slug' => 'bioteknologi',
                'deskripsi' => 'Program studi yang berfokus pada penelitian biologi molekuler, biofarmasi, dan aplikasi teknologi hayati.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-pertanian-ipb',
                'nama' => 'Teknologi Pertanian',
                'slug' => 'teknologi-pertanian',
                'deskripsi' => 'Program studi yang mempelajari sistem produksi tanaman, pemrosesan hasil pertanian, dan teknologi pangan.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-peternakan-ipb',
                'nama' => 'Peternakan',
                'slug' => 'peternakan',
                'deskripsi' => 'Program studi yang mempelajari nutrisi ternak, genetika, dan teknologinya untuk produksi hewan yang berkelanjutan.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-matematika-dan-ilmu-pengetahuan-alam-ipb',
                'nama' => 'Biologi',
                'slug' => 'biologi',
                'deskripsi' => 'Program studi yang mempelajari ilmu kehidupan dari sel hingga ekosistem, dengan fokus pada riset dan konservasi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-kedokteran-universitas-airlangga',
                'nama' => 'Kedokteran',
                'slug' => 'kedokteran',
                'deskripsi' => 'Program studi yang mempersiapkan dokter melalui pembelajaran klinis, ilmu kesehatan dasar, dan pelayanan pasien.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-farmasi-universitas-airlangga',
                'nama' => 'Farmasi',
                'slug' => 'farmasi',
                'deskripsi' => 'Program studi yang mengajarkan pengembangan obat, manajemen farmasi, dan penelitian kefarmasian.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-kesehatan-masyarakat-universitas-airlangga',
                'nama' => 'Kesehatan Masyarakat',
                'slug' => 'kesehatan-masyarakat',
                'deskripsi' => 'Program studi yang mempelajari promotif, preventif, dan pengendalian faktor risiko kesehatan masyarakat.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-sepuluh-nopember',
                'nama' => 'Teknik Sipil',
                'slug' => 'teknik-sipil-its',
                'deskripsi' => 'Program studi teknik sipil yang mempelajari desain dan konstruksi struktur, geoteknik, serta manajemen konstruksi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-kelautan-universitas-sepuluh-nopember',
                'nama' => 'Teknologi Kelautan',
                'slug' => 'teknologi-kelautan',
                'deskripsi' => 'Program studi yang mempelajari teknologi kapal, kelistrikan kelautan, dan sistem kelautan untuk industri maritim.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-industri-kreatif-universitas-sepuluh-nopember',
                'nama' => 'Teknik Industri',
                'slug' => 'teknik-industri-its',
                'deskripsi' => 'Program studi teknik industri yang mengoptimalkan sistem produksi, logistik, dan manajemen kualitas.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-diponegoro',
                'nama' => 'Teknik Mesin',
                'slug' => 'teknik-mesin-undip',
                'deskripsi' => 'Program studi yang mempelajari energi, mekanika, dan desain mesin untuk aplikasi industri yang berkelanjutan.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-ekonomika-dan-bisnis-universitas-diponegoro',
                'nama' => 'Manajemen',
                'slug' => 'manajemen-undip',
                'deskripsi' => 'Program studi yang mempelajari strategi bisnis, organisasi, dan kepemimpinan untuk sektor publik dan swasta.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-hukum-universitas-diponegoro',
                'nama' => 'Hukum',
                'slug' => 'hukum-undip',
                'deskripsi' => 'Program studi hukum yang menyiapkan ahli hukum untuk advokasi, kebijakan publik, dan praktik hukum yang etis.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-informasi-telkom-university',
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika-telkom',
                'deskripsi' => 'Program studi yang mempelajari pengembangan perangkat lunak, sistem jaringan, dan aplikasi digital untuk industri telekomunikasi.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-ilmu-komputer-universitas-brawijaya',
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika-brawijaya',
                'deskripsi' => 'Program studi yang mempelajari pemrograman, data science, dan sistem informasi untuk kebutuhan bisnis dan riset.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-sebelas-maret',
                'nama' => 'Teknik Sipil',
                'slug' => 'teknik-sipil-uns',
                'deskripsi' => 'Program studi teknik sipil yang fokus pada perencanaan dan konstruksi infrastruktur publik dan gedung.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-negeri-yogyakarta',
                'nama' => 'Teknik Elektroteknik',
                'slug' => 'teknik-elektroteknik-uny',
                'deskripsi' => 'Program studi yang mempelajari sistem tenaga listrik, elektronika, dan automasi industri.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-ilmu-pendidikan-universitas-negeri-semarang',
                'nama' => 'Teknologi Informasi',
                'slug' => 'teknologi-informasi-unnes',
                'deskripsi' => 'Program studi yang mempelajari ilmu komputer, pendidikan berbasis teknologi, dan pengembangan aplikasi pendidikan.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-jember',
                'nama' => 'Teknik Mesin',
                'slug' => 'teknik-mesin-jember',
                'deskripsi' => 'Program studi yang mempelajari desain mesin, energi, dan teknologi manufaktur untuk industri dan pembangunan.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-gadjah-mada',
                'nama' => 'Teknik Industri',
                'slug' => 'teknik-industri-ugm',
                'deskripsi' => 'Program studi yang menggabungkan rekayasa produksi, manajemen kualitas, dan optimasi sistem industri.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-informasi-universitas-kristen-petra',
                'nama' => 'Teknik Informatika',
                'slug' => 'teknik-informatika-petra',
                'deskripsi' => 'Program studi yang mempelajari multimedia, sistem informasi, dan pengembangan aplikasi untuk kebutuhan bisnis kreatif.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknik-universitas-katolik-parahyangan',
                'nama' => 'Teknik Elektro',
                'slug' => 'teknik-elektro-parahyangan',
                'deskripsi' => 'Program studi teknik elektro yang fokus pada sistem daya, elektronika, dan otomasi industri.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-informasi-universitas-atma-jaya-yogyakarta',
                'nama' => 'Sistem Informasi',
                'slug' => 'sistem-informasi-atma-jaya-yogyakarta',
                'deskripsi' => 'Program studi yang mempelajari desain sistem informasi, manajemen data, dan aplikasi bisnis digital.',
                'status' => 'active',
            ],
            [
                'fakultas_slug' => 'fakultas-teknologi-industri-universitas-islam-indonesia',
                'nama' => 'Teknik Industri',
                'slug' => 'teknik-industri-uii',
                'deskripsi' => 'Program studi yang mempelajari optimasi proses produksi, manajemen rantai pasokan, dan kualitas industri.',
                'status' => 'active',
            ],
        ];

        DB::transaction(function () use ($departments) {
            foreach ($departments as $department) {
                $fakultasId = Fakultas::where('slug', $department['fakultas_slug'])->value('id');
                if (!$fakultasId) {
                    continue;
                }

                Jurusan::create([
                    'fakultas_id' => $fakultasId,
                    'nama' => $department['nama'],
                    'slug' => $department['slug'],
                    'deskripsi' => $department['deskripsi'],
                    'status' => $department['status'],
                ]);
            }
        });
    }
}
