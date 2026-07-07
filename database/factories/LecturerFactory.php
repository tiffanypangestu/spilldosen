<?php

namespace Database\Factories;

use App\Models\Dosen;
use App\Models\Fakultas;
use App\Models\Jurusan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Dosen>
 */
class LecturerFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Dosen::class;

    /**
     * A static counter to ensure unique slugs and emails.
     */
    private static int $order = 1;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titlePrefix = fake()->randomElement(['', 'Dr. ', 'Prof. Dr. ', 'Ir. ', 'Prof. ']);
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();
        $titleSuffix = fake()->randomElement([', M.T.', ', M.Kom.', ', Ph.D.', ', M.Si.', ', M.B.A.', ', M.H.', ', M.Pd.', ', M.Psi.']);
        
        $id = self::$order++;
        
        $nama = $titlePrefix . $firstName . ' ' . $lastName . $titleSuffix;
        $slug = Str::slug($firstName . ' ' . $lastName) . '-' . $id;
        
        $email = strtolower($firstName . '.' . $lastName) . $id . '@univ.ac.id';

        $bidangKeahlianList = [
            'Kecerdasan Buatan & Logika', 'Rekayasa Perangkat Lunak', 'Keamanan Siber', 
            'Jaringan Komputer', 'Sistem Informasi Bisnis', 'Mekatronika & Robotika',
            'Teknik Struktur', 'Hukum Perdata Internasional', 'Ekonomi Pembangunan',
            'Psikologi Industri & Organisasi', 'Komunikasi Politik', 'Sains Data'
        ];

        return [
            'fakultas_id' => Fakultas::factory(),
            'jurusan_id' => Jurusan::factory(),
            'nama' => $nama,
            'slug' => $slug,
            'foto' => null,
            'gelar' => trim($titleSuffix, ', '),
            'jabatan' => fake()->randomElement(['Asisten Ahli', 'Lektor', 'Lektor Kepala', 'Guru Besar']),
            'biografi' => fake()->paragraph(),
            'bidang_keahlian' => fake()->randomElement($bidangKeahlianList),
            'ruang_kerja' => 'Gedung ' . fake()->randomElement(['A', 'B', 'C', 'D', 'Lab IT']) . ' R.' . fake()->numberBetween(100, 400),
            'jam_konsultasi' => fake()->randomElement(['Senin & Rabu, 10:00 - 12:00', 'Selasa & Kamis, 13:00 - 15:00', 'Jumat, 09:00 - 11:00']),
            'email' => $email,
            'nomor_hp' => '08' . fake()->numerify('##########'),
            'website' => 'https://staff.univ.ac.id/' . Str::slug($firstName . ' ' . $lastName),
            'pengalaman_mengajar' => fake()->paragraph(),
            'status' => 'active',
        ];
    }
}
