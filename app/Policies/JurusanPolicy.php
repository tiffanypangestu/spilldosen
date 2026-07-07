<?php

namespace App\Policies;

use App\Models\Jurusan;
use App\Models\User;

class JurusanPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Jurusan $jurusan): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator']);
    }

    public function update(User $user, Jurusan $jurusan): bool
    {
        return $user->role === 'Admin';
    }

    public function delete(User $user, Jurusan $jurusan): bool
    {
        return $user->role === 'Admin';
    }
}
