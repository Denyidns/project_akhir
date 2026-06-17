<?php

namespace App\Policies;

use App\Models\User;
use App\Models\tugas;

class TugasPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function view(User $user, tugas $model): bool
    {
        return $user->hasRole('admin') || $model->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function update(User $user, tugas $model): bool
    {
        return $user->hasRole('admin') || $model->user_id === $user->id;
    }

    public function delete(User $user, tugas $model): bool
    {
        return $user->hasRole('admin');
    }
}
