<?php

namespace Database\Factories;

use App\Models\AISummary;
use App\Models\Dosen;
use App\Models\MataKuliah;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AISummary>
 */
class AISummaryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = AISummary::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['dosen', 'mata_kuliah']);
        $totalReview = fake()->numberBetween(5, 50);
        $positive = fake()->numberBetween(0, $totalReview);
        $negative = $totalReview - $positive;

        return [
            'dosen_id' => $type === 'dosen' ? Dosen::factory() : null,
            'mata_kuliah_id' => $type === 'mata_kuliah' ? MataKuliah::factory() : null,
            'ringkasan' => 'Berdasarkan ulasan mahasiswa, subjek ini dikenal ' . fake()->randomElement(['memiliki penjelasan yang sangat terstruktur', 'cukup berat dalam beban tugas praktikum', 'sangat mengutamakan pemahaman konsep mendasar']),
            'rekomendasi' => 'Tips sukses: ' . fake()->randomElement(['luangkan waktu belajar mandiri 2 jam per minggu', 'jangan menunda pengerjaan tugas besar', 'hadir tepat waktu untuk nilai absensi maksimal']),
            'total_review' => $totalReview,
            'sentimen_positif' => $positive,
            'sentimen_negatif' => $negative,
        ];
    }
}
