<?php

namespace Database\Seeders;

use App\Models\Fakultas;
use App\Models\Jurusan;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Seed Admins
        User::factory()->create([
            'nama' => 'Administrator SpillDosen',
            'username' => 'admin',
            'email' => 'admin@spilldosen.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'status' => 'active',
        ]);

        User::factory()->create([
            'nama' => 'Admin Utama',
            'username' => 'adminutama',
            'email' => 'admin.utama@spilldosen.ac.id',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'status' => 'active',
        ]);

        // 2. Seed Moderators
        for ($i = 1; $i <= 3; $i++) {
            User::factory()->create([
                'nama' => 'Moderator ' . $i,
                'username' => 'moderator' . $i,
                'email' => 'moderator' . $i . '@spilldosen.ac.id',
                'password' => Hash::make('mod123'),
                'role' => 'Moderator',
                'status' => 'active',
            ]);
        }

        // 3. Seed Mahasiswa (Student Users with Profiles)
        $fakultas = Fakultas::all();

        // Create 50 students
        for ($i = 1; $i <= 50; $i++) {
            $user = User::factory()->create([
                'role' => 'Mahasiswa',
            ]);

            // Pick a random fakultas and one of its jurusans
            $selectedFakultas = $fakultas->random();
            $jurusan = Jurusan::where('fakultas_id', $selectedFakultas->id)->get();
            $selectedJurusan = $jurusan->isNotEmpty() ? $jurusan->random() : null;

            // Create profile
            Profile::factory()->create([
                'user_id' => $user->id,
                'fakultas_id' => $selectedFakultas->id,
                'jurusan_id' => $selectedJurusan ? $selectedJurusan->id : null,
            ]);
        }
    }
}
