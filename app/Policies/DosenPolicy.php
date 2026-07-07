<?php

namespace App\Policies;

use App\Models\Dosen;
use App\Models\User;

class DosenPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Dosen $dosen): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator']);
    }

    public function update(User $user, Dosen $dosen): bool
    {
        return in_array($user->role, ['Admin', 'Moderator']);
    }

    public function delete(User $user, Dosen $dosen): bool
    {
        return $user->role === 'Admin';
    }
}
