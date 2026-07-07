<?php

namespace Database\Factories;

use App\Models\Bookmark;
use App\Models\Diskusi;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bookmark>
 */
class BookmarkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Bookmark::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['dosen', 'mata_kuliah', 'diskusi']);
        
        return [
            'user_id' => User::factory(),
            'dosen_id' => $type === 'dosen' ? Dosen::factory() : null,
            'mata_kuliah_id' => $type === 'mata_kuliah' ? MataKuliah::factory() : null,
            'diskusi_id' => $type === 'diskusi' ? Diskusi::factory() : null,
        ];
    }
}
