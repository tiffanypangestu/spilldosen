<?php

namespace App\Policies;

use App\Models\Bookmark;
use App\Models\User;

class BookmarkPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Bookmark $bookmark): bool
    {
        return $user->role === 'Admin' 
            || $user->role === 'Moderator' 
            || $user->id === $bookmark->user_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator', 'Mahasiswa']) 
            && $user->status === 'active';
    }

    public function update(User $user, Bookmark $bookmark): bool
    {
        return $user->role === 'Admin' 
            || $user->id === $bookmark->user_id;
    }

    public function delete(User $user, Bookmark $bookmark): bool
    {
        return $user->role === 'Admin' 
            || $user->id === $bookmark->user_id;
    }
}
