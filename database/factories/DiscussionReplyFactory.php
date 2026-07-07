<?php

namespace Database\Factories;

use App\Models\BalasanDiskusi;
use App\Models\Diskusi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BalasanDiskusi>
 */
class DiscussionReplyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BalasanDiskusi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'diskusi_id' => Diskusi::factory(),
            'user_id' => User::factory(),
            'parent_id' => null, // Can be overridden in states or seeders
            'isi_balasan' => fake()->paragraph(2),
        ];
    }
}
