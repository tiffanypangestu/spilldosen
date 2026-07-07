<?php

namespace Database\Factories;

use App\Models\Diskusi;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Diskusi>
 */
class DiscussionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Diskusi::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judulList = [
            'Tips dapet A di Matkul Kalkulus?', 'Cara ngajuin beasiswa PPA gimana ya?',
            'Dosen wali paling pengertian siapa guys?', 'Rekomendasi peminatan di Fasilkom',
            'Beli buku cetak kuliah di mana yang murah?', 'Curhat tugas besar numpuk banget minggu ini',
            'Ada yang mau gabung tim lomba Hackathon?', 'Review dosen pengampu matkul Alpro semester ini'
        ];

        $judul = fake()->randomElement($judulList) . ' ' . fake()->unique()->numerify('###');

        return [
            'user_id' => User::factory(),
            'kategori' => fake()->randomElement(['Akademik', 'Mata Kuliah', 'Dosen', 'Tips & Trik', 'Seputar Kampus']),
            'judul' => $judul,
            'slug' => Str::slug($judul),
            'isi' => fake()->paragraph(4),
            'anonim' => fake()->boolean(20),
            'jumlah_dilihat' => fake()->numberBetween(10, 500),
            'status' => 'active',
        ];
    }
}
