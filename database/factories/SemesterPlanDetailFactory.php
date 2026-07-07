<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\SemesterPlan;
use App\Models\SemesterPlanDetail;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SemesterPlanDetail>
 */
class SemesterPlanDetailFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = SemesterPlanDetail::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'semester_plan_id' => SemesterPlan::factory(),
            'mata_kuliah_id' => MataKuliah::factory(),
            'dosen_id' => Dosen::factory(),
            'target_nilai' => fake()->randomElement(['A', 'A-', 'B+', 'B', 'B-', 'C+']),
            'status' => fake()->randomElement(['planned', 'taken']),
        ];
    }
}
