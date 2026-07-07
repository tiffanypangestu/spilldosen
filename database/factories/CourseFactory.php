<?php

namespace Database\Factories;

use App\Models\Jurusan;
use App\Models\MataKuliah;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MataKuliah>
 */
class CourseFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = MataKuliah::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaList = [
            'Struktur Data', 'Algoritma dan Pemrograman', 'Basis Data', 'Jaringan Komputer',
            'Sistem Operasi', 'Kecerdasan Buatan', 'Metodologi Penelitian', 'Pemrograman Web',
            'Rekayasa Perangkat Lunak', 'Interaksi Manusia dan Komputer', 'Kriptografi',
            'Matematika Diskrit', 'Kalkulus 1', 'Kalkulus 2', 'Statistika Dasar',
            'Pancasila', 'Kewarganegaraan', 'Bahasa Indonesia', 'Bahasa Inggris',
            'Fisika Dasar', 'Kimia Dasar', 'Biologi Umum', 'Pengantar Manajemen',
            'Pengantar Akuntansi', 'Ekonomi Mikro', 'Ekonomi Makro', 'Hukum Perdata',
            'Hukum Pidana', 'Hukum Tata Negara', 'Psikologi Umum', 'Komunikasi Massa',
            'Sosiologi Komunikasi', 'Hubungan Internasional', 'Teori Hubungan Internasional',
            'Etika Profesi', 'Keamanan Informasi', 'Pengenalan IoT', 'Metode Numerik'
        ];

        $nama = fake()->randomElement($namaList);

        $kode = strtoupper(fake()->unique()->bothify('??###'));

        return [
            'jurusan_id' => Jurusan::factory(),
            'kode' => $kode,
            'nama' => $nama,
            'slug' => Str::slug($nama) . '-' . strtolower($kode),
            'deskripsi' => fake()->paragraph(),
            'sks' => fake()->randomElement([2, 3, 4]),
            'semester' => fake()->numberBetween(1, 8),
            'tingkat_kesulitan' => fake()->randomElement(['Mudah', 'Sedang', 'Sulit']),
            'status' => 'active',
        ];
    }
}
