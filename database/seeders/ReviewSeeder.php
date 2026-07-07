<?php

namespace Database\Seeders;

use App\Models\AISummary;
use App\Models\Dosen;
use App\Models\GradePrediction;
use App\Models\LaporanReview;
use App\Models\MataKuliah;
use App\Models\Review;
use App\Models\SemesterPlan;
use App\Models\SemesterPlanDetail;
use App\Models\User;
use App\Models\VoteReview;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'Mahasiswa')->get();
        $dosens = Dosen::all();
        $courses = MataKuliah::all();

        // 1. Create Reviews (approx 200 reviews)
        for ($i = 0; $i < 200; $i++) {
            $user = $users->random();
            $dosen = $dosens->random();
            
            // Get a course taught by this lecturer or a random course
            $course = $dosen->mataKuliahs->isNotEmpty() 
                ? $dosen->mataKuliahs->random() 
                : $courses->random();

            $review = Review::factory()->create([
                'user_id' => $user->id,
                'dosen_id' => $dosen->id,
                'mata_kuliah_id' => $course->id,
            ]);

            // 2. Add some votes (Helpful / Tidak Helpful) to this review
            $voters = $users->where('id', '!=', $user->id)->random(fake()->numberBetween(0, 5));
            foreach ($voters as $voter) {
                VoteReview::create([
                    'review_id' => $review->id,
                    'user_id' => $voter->id,
                    'tipe_vote' => fake()->randomElement(['Helpful', 'Tidak Helpful']),
                ]);
            }

            // 3. 5% chance of being reported
            if (fake()->boolean(5)) {
                LaporanReview::create([
                    'review_id' => $review->id,
                    'user_id' => $users->where('id', '!=', $user->id)->random()->id,
                    'alasan' => fake()->randomElement(['Mengandung SARA', 'Bahasa tidak sopan', 'Ulasan tidak relevan', 'Spam']),
                    'deskripsi' => fake()->sentence(),
                    'status' => 'pending',
                ]);
            }
        }

        // 4. Generate AI Summaries for Lecturers
        foreach ($dosens as $dosen) {
            $reviewCount = Review::where('dosen_id', $dosen->id)->count();
            if ($reviewCount > 0) {
                $pos = fake()->numberBetween(0, $reviewCount);
                $neg = $reviewCount - $pos;
                AISummary::factory()->create([
                    'dosen_id' => $dosen->id,
                    'mata_kuliah_id' => null,
                    'total_review' => $reviewCount,
                    'sentimen_positif' => $pos,
                    'sentimen_negatif' => $neg,
                ]);
            }
        }

        // 5. Generate AI Summaries for Courses
        foreach ($courses as $course) {
            $reviewCount = Review::where('mata_kuliah_id', $course->id)->count();
            if ($reviewCount > 0) {
                $pos = fake()->numberBetween(0, $reviewCount);
                $neg = $reviewCount - $pos;
                AISummary::factory()->create([
                    'dosen_id' => null,
                    'mata_kuliah_id' => $course->id,
                    'total_review' => $reviewCount,
                    'sentimen_positif' => $pos,
                    'sentimen_negatif' => $neg,
                ]);
            }
        }

        // 6. Generate Grade Predictions
        foreach ($users as $user) {
            $selectedCourses = $courses->random(fake()->numberBetween(1, 4));
            foreach ($selectedCourses as $course) {
                GradePrediction::factory()->create([
                    'user_id' => $user->id,
                    'mata_kuliah_id' => $course->id,
                ]);
            }
        }

        // 7. Generate Semester Plans & Details
        foreach ($users as $user) {
            $semesterPlan = SemesterPlan::factory()->create([
                'user_id' => $user->id,
            ]);

            $selectedCourses = $courses->random(fake()->numberBetween(3, 5));
            foreach ($selectedCourses as $course) {
                $dosen = $dosens->where('jurusan_id', $course->jurusan_id)->first() ?? $dosens->random();
                SemesterPlanDetail::factory()->create([
                    'semester_plan_id' => $semesterPlan->id,
                    'mata_kuliah_id' => $course->id,
                    'dosen_id' => $dosen->id,
                ]);
            }
        }
    }
}
