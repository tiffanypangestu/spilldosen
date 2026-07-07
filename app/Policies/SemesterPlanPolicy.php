<?php

namespace App\Policies;

use App\Models\SemesterPlan;
use App\Models\User;

class SemesterPlanPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, SemesterPlan $semesterPlan): bool
    {
        return $user->role === 'Admin' 
            || $user->role === 'Moderator' 
            || $user->id === $semesterPlan->user_id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['Admin', 'Moderator', 'Mahasiswa']) 
            && $user->status === 'active';
    }

    public function update(User $user, SemesterPlan $semesterPlan): bool
    {
        return $user->role === 'Admin' 
            || $user->id === $semesterPlan->user_id;
    }

    public function delete(User $user, SemesterPlan $semesterPlan): bool
    {
        return $user->role === 'Admin' 
            || $user->id === $semesterPlan->user_id;
    }
}
