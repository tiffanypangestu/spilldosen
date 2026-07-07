<?php

namespace App\Policies;

use App\Models\MataKuliah;
use App\Models\User;

class MataKuliahPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, MataKuliah $mataKuliah): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator']);
    }

    public function update(User $user, MataKuliah $mataKuliah): bool
    {
        return in_array($user->role, ['Admin', 'Moderator']);
    }

    public function delete(User $user, MataKuliah $mataKuliah): bool
    {
        return $user->role === 'Admin';
    }
}
