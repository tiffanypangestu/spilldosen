<?php

namespace Database\Seeders;

use App\Models\Dosen;
use App\Models\Jurusan;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusans = Jurusan::all();

        foreach ($jurusans as $jurusan) {
            // Get courses in this department
            $courses = MataKuliah::where('jurusan_id', $jurusan->id)->get();

            // Create 6 lecturers per department (27 * 6 = 162 total lecturers)
            for ($i = 0; $i < 6; $i++) {
                $dosen = Dosen::factory()->create([
                    'fakultas_id' => $jurusan->fakultas_id,
                    'jurusan_id' => $jurusan->id,
                ]);

                // Attach 2 to 3 random courses from the same department
                if ($courses->isNotEmpty()) {
                    $selectedCourses = $courses->random(min(fake()->numberBetween(2, 3), $courses->count()));
                    
                    foreach ($selectedCourses as $course) {
                        $dosen->mataKuliahs()->attach($course->id, [
                            'semester' => fake()->randomElement(['Ganjil', 'Genap']),
                            'tahun_ajaran' => fake()->randomElement(['2023/2024', '2024/2025', '2025/2026']),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            }
        }
    }
}
