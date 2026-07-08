<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UniversitySeeder::class,
            FacultySeeder::class,
            DepartmentSeeder::class,
            CourseSeeder::class,
            LecturerSeeder::class,
            UserSeeder::class,
            BadgeSeeder::class,
            SettingSeeder::class,
            ReviewSeeder::class,
            DiscussionSeeder::class,
        ]);
    }
}
