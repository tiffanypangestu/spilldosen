<?php

namespace Database\Factories;

use App\Models\SemesterPlan;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SemesterPlan>
 */
class SemesterPlanFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SemesterPlan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $semester = fake()->numberBetween(1, 8);
        return [
            'user_id' => User::factory(),
            'nama_rencana' => 'Rencana Kuliah Semester ' . $semester,
            'semester' => $semester,
            'tahun_ajaran' => fake()->randomElement(['2023/2024', '2024/2025', '2025/2026']),
        ];
    }
}
