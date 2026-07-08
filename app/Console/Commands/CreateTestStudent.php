<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateTestStudent extends Command
{
    protected $signature = 'student:create';
    protected $description = 'Create a known test student user';

    public function handle()
    {
        $user = User::updateOrCreate(
            ['email' => 'mahasiswa@spilldosen.ac.id'],
            [
                'nama' => 'Budi Mahasiswa',
                'username' => 'mahasiswa',
                'password' => Hash::make('mahasiswa123'),
                'role' => 'Mahasiswa',
                'status' => 'active',
            ]
        );

        Profile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'fakultas_id' => 1,
                'jurusan_id' => 1
            ]
        );

        $this->info("Student user created successfully: mahasiswa@spilldosen.ac.id");
    }
}
