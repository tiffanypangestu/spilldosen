<?php

namespace App\Policies;

use App\Models\Diskusi;
use App\Models\User;

class DiskusiPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Diskusi $diskusi): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator', 'Mahasiswa']) 
            && $user->email_verified_at 
            && $user->status === 'active';
    }

    public function update(User $user, Diskusi $diskusi): bool
    {
        return $user->role === 'Admin' 
            || $user->role === 'Moderator' 
            || $user->id === $diskusi->user_id;
    }

    public function delete(User $user, Diskusi $diskusi): bool
    {
        return $user->role === 'Admin' 
            || $user->role === 'Moderator' 
            || $user->id === $diskusi->user_id;
    }
}
