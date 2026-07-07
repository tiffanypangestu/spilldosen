<?php

namespace Database\Factories;

use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Profile::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $jenisKelamin = fake()->randomElement(['L', 'P']);
        
        return [
            'user_id' => User::factory(),
            'nomor_hp' => '08' . fake()->numerify('##########'), // Realistic Indo phone
            'npm' => fake()->unique()->numerify('##########'), // 10-digit NPM
            'fakultas_id' => Fakultas::factory(),
            'jurusan_id' => Jurusan::factory(),
            'angkatan' => fake()->numberBetween(2018, 2026),
            'jenis_kelamin' => $jenisKelamin,
            'tanggal_lahir' => fake()->dateTimeBetween('-28 years', '-18 years')->format('Y-m-d'),
            'bio' => fake()->sentence(),
            'foto' => null,
        ];
    }
}
