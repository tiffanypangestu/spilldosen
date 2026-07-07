<?php

namespace Database\Factories;

use App\Models\Fakultas;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Fakultas>
 */
class FacultyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Fakultas::class;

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
            'Fakultas Teknik',
            'Fakultas Ilmu Komputer',
            'Fakultas Kedokteran',
            'Fakultas Ekonomi dan Bisnis',
            'Fakultas Hukum',
            'Fakultas Matematika dan Ilmu Pengetahuan Alam',
            'Fakultas Ilmu Sosial dan Ilmu Politik',
            'Fakultas Psikologi',
            'Fakultas Ilmu Budaya',
            'Fakultas Farmasi',
            'Fakultas Kesehatan Masyarakat',
            'Fakultas Kehutanan',
            'Fakultas Pertanian',
            'Fakultas Kedokteran Gigi',
            'Fakultas Seni Rupa dan Desain',
        ];

        try {
            $nama = fake()->unique()->randomElement($namaList);
        } catch (\OverflowException $e) {
            $nama = 'Fakultas ' . ucfirst(fake()->word()) . ' ' . self::$order++;
        }

        return [
            'nama' => $nama,
            'slug' => Str::slug($nama),
            'deskripsi' => fake()->paragraph(),
            'logo' => null,
            'status' => 'active',
        ];
    }
}
