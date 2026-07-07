<?php

namespace Database\Factories;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notifikasi>
 */
class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Notifikasi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'judul' => fake()->randomElement(['Review Baru Disetujui', 'Diskusi Anda Dijawab', 'Pemberitahuan Sistem']),
            'pesan' => fake()->sentence(8),
            'tipe' => fake()->randomElement(['review', 'discussion', 'system']),
            'url' => fake()->randomElement(['/reviews', '/discussions', null]),
            'sudah_dibaca' => fake()->boolean(20), // 20% read
        ];
    }
}
