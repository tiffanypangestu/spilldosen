<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FakultasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fakultas = [
            [
                'nama' => 'Fakultas Ilmu Komputer',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas yang berfokus pada teknologi informasi, ilmu komputer, sistem informasi, dan rekayasa perangkat lunak.',
                'logo' => 'fasilkom.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Teknik',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas teknik multidisiplin yang mencakup teknik sipil, mesin, elektro, kimia, industri, dan metalurgi.',
                'logo' => 'ft.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Kedokteran',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas pendidikan kedokteran dan kesehatan terkemuka untuk menghasilkan dokter spesialis dan peneliti medis.',
                'logo' => 'fk.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Ekonomi dan Bisnis',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas yang berfokus pada ilmu ekonomi, manajemen bisnis, akuntansi, dan kebijakan publik.',
                'logo' => 'feb.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Hukum',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas hukum tertua dan terkemuka yang menghasilkan ahli hukum, hakim, jaksa, dan advokat profesional.',
                'logo' => 'fh.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Matematika dan Ilmu Pengetahuan Alam',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas yang berfokus pada riset dasar sains dasar meliputi matematika, fisika, kimia, dan biologi.',
                'logo' => 'fmipa.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Ilmu Sosial dan Ilmu Politik',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas ilmu sosial yang mengkaji sosiologi, ilmu politik, komunikasi, dan hubungan internasional.',
                'logo' => 'fisip.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Psikologi',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas yang mempelajari perilaku manusia, kesehatan mental, psikologi klinis, organisasi, dan perkembangan anak.',
                'logo' => 'fpsi.png',
                'status' => 'active',
            ],
            [
                'nama' => 'Fakultas Ilmu Budaya',
                'universitas' => 'Universitas Indonesia',
                'kota' => 'Depok',
                'pulau' => 'Jawa',
                'deskripsi' => 'Fakultas yang mempelajari bahasa, sastra, sejarah, arkeologi, dan filsafat kebudayaan.',
                'logo' => 'fib.png',
                'status' => 'active',
            ],
        ];

        foreach ($fakultas as $f) {
            Fakultas::create([
                'nama' => $f['nama'],
                'universitas' => $f['universitas'] ?? null,
                'kota' => $f['kota'] ?? null,
                'pulau' => $f['pulau'] ?? 'Jawa',
                'slug' => Str::slug($f['nama']),
                'deskripsi' => $f['deskripsi'],
                'logo' => $f['logo'],
                'status' => $f['status'],
            ]);
        }
    }
}
