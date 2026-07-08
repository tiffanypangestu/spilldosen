<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UniversitySeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $universities = [
            // Add university records here.
        ];

        DB::transaction(function () use ($universities) {
            foreach ($universities as $university) {
                // Implement university seeding when model/table exists.
            }
        });
    }
}
