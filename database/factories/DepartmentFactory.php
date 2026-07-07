<?php

namespace Database\Factories;

use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Jurusan>
 */
class DepartmentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Jurusan::class;

    /**
     * A static counter fallback.
     */
    private static int $order = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $namaList = [
            'Teknik Sipil', 'Teknik Mesin', 'Teknik Elektro', 'Teknik Kimia', 'Teknik Industri',
            'Ilmu Komputer', 'Sistem Informasi', 'Teknologi Informasi',
            'Kedokteran', 'Ilmu Keperawatan', 'Ilmu Gizi', 'Farmasi',
            'Manajemen', 'Akuntansi', 'Ilmu Ekonomi', 'Ekonomi Pembangunan',
            'Ilmu Hukum', 'Hukum Bisnis',
            'Matematika', 'Fisika', 'Kimia', 'Biologi', 'Statistika', 'Aktuaria',
            'Ilmu Komunikasi', 'Ilmu Politik', 'Sosiologi', 'Hubungan Internasional', 'Antropologi',
            'Psikologi', 'Arsitektur', 'Teknik Lingkungan', 'Teknik Geologi',
            'Sastra Indonesia', 'Sastra Inggris', 'Sejarah', 'Arkeologi', 'Filsafat'
        ];

        try {
            $nama = fake()->unique()->randomElement($namaList);
        } catch (\OverflowException $e) {
            $nama = 'Jurusan ' . ucfirst(fake()->word()) . ' ' . self::$order++;
        }

        return [
            'fakultas_id' => Fakultas::factory(),
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => fake()->paragraph(),
            'status' => 'active',
        ];
    }
}
