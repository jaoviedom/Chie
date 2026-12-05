<?php

namespace App\Policies;

use App\Models\Ficha;
use App\Models\User;

class FichaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'Admin';
    }

    public function create(User $user): bool
    {
        return $user->role === 'Admin';
    }

    public function update(User $user, Ficha $ficha): bool
    {
        return $user->role === 'Admin';
    }

    public function manageAprendices(User $user, Ficha $ficha): bool
    {
        return $user->role === 'Admin'
            || ($user->role === 'Instructor' && $ficha->instructor_gerente_id === $user->id);
    }

    public function manageInstructores(User $user, Ficha $ficha): bool
    {
        return $this->manageAprendices($user, $ficha);
    }
}
