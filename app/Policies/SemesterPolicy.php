<?php

namespace App\Policies;

use App\Models\User;
use App\Models\semester;

class SemesterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function view(User $user, semester $model): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, semester $model): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, semester $model): bool
    {
        return $user->hasRole('admin');
    }
}
