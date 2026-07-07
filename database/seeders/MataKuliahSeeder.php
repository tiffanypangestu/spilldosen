<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\MataKuliah;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusans = Jurusan::all();

        // Standard courses that will be seeded for each department to ensure we have a rich list
        $courseTemplates = [
            'Dasar-dasar',
            'Pengantar',
            'Metodologi & Analisis',
            'Kapita Selekta',
            'Penerapan Praktis',
            'Etika & Profesi',
            'Topik Khusus',
            'Tugas Akhir & Seminar'
        ];

        foreach ($jurusans as $jurusan) {
            // Generate 4 to 5 courses per department
            $count = fake()->numberBetween(4, 5);
            for ($i = 0; $i < $count; $i++) {
                $template = $courseTemplates[$i % count($courseTemplates)];
                $nama = $template . ' ' . $jurusan->nama;
                
                // Let's create with CourseFactory but customize the name, slug, and jurusan_id
                MataKuliah::factory()->create([
                    'jurusan_id' => $jurusan->id,
                    'nama' => $nama,
                    'slug' => \Illuminate\Support\Str::slug($nama) . '-' . strtolower(fake()->bothify('??###')),
                ]);
            }
        }
    }
}
