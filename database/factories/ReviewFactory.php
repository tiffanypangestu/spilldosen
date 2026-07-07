<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Review>
 */
class ReviewFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Review::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judulList = [
            'Dosennya asik banget!', 'Penjelasan materi sangat detail', 'Tugasnya lumayan banyak',
            'Ujiannya sulit tapi fair', 'Sangat direkomendasikan untuk matkul ini', 
            'Dosen pelit nilai, hati-hati', 'Kelasnya santai tapi masuk materi',
            'Komunikasi dosen kurang baik', 'Dosen ramah dan humoris', 'Disiplin tapi seru'
        ];

        return [
            'user_id' => User::factory(),
            'dosen_id' => Dosen::factory(),
            'mata_kuliah_id' => MataKuliah::factory(),
            'semester' => fake()->randomElement(['Ganjil', 'Genap']),
            'tahun_ajaran' => fake()->randomElement(['2023/2024', '2024/2025', '2025/2026']),
            
            // Ratings (1-5)
            'kualitas_mengajar' => fake()->numberBetween(1, 5),
            'tingkat_kesulitan' => fake()->numberBetween(1, 5),
            'beban_tugas' => fake()->numberBetween(1, 5),
            'absensi' => fake()->numberBetween(1, 5),
            'komunikasi' => fake()->numberBetween(1, 5),
            'penilaian_nilai' => fake()->randomElement(['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E']),
            'tingkat_kesulitan_ujian' => fake()->numberBetween(1, 5),
            'keramahan' => fake()->numberBetween(1, 5),
            'rekomendasi' => fake()->boolean(70), // 70% chance of recommendation
            
            // Content
            'judul' => fake()->randomElement($judulList),
            'isi_review' => fake()->paragraph(3),
            'kelebihan' => fake()->sentence(),
            'kekurangan' => fake()->sentence(),
            'tips' => fake()->sentence(),
            
            // Others
            'anonim' => fake()->boolean(30), // 30% chance anonymous
            'status' => 'active',
        ];
    }
}
