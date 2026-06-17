<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Dosen;

class DosenPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function view(User $user, Dosen $model): bool
    {
        return $user->hasRole('admin') || $user->hasRole('mahasiswa');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Dosen $model): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Dosen $model): bool
    {
        return $user->hasRole('admin');
    }
}
