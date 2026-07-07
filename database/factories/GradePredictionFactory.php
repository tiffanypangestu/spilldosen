<?php

namespace Database\Factories;

use App\Models\GradePrediction;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GradePrediction>
 */
class GradePredictionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = GradePrediction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nilai = fake()->randomElement(['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'D', 'E']);
        $percentage = fake()->numberBetween(60, 98);
        return [
            'user_id' => User::factory(),
            'mata_kuliah_id' => MataKuliah::factory(),
            'prediksi_nilai' => $nilai,
            'probabilitas' => $percentage / 100, // 0.60 to 0.98
            'catatan' => 'AI memprediksi probabilitas kelulusan ' . $nilai . ' sebesar ' . $percentage . '% berdasarkan tingkat kesulitan matkul.',
        ];
    }
}
