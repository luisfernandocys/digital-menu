<?php

namespace App\Policies;

use App\User;
use App\Models\Level;
use Illuminate\Auth\Access\HandlesAuthorization;

class LevelPolicy
{
    use HandlesAuthorization;

    // ¿Quién puede ver la lista? Solo Admin
    public function viewAny(User $user)
    {
        return $user->isAdmin();
    }

    // ¿Quién puede ver un nivel específico? Solo Admin
    public function view(User $user, Level $level)
    {
        return $user->isAdmin();
    }

    // ¿Quién puede crear? Solo Admin
    public function create(User $user)
    {
        return $user->isAdmin();
    }

    // ¿Quién puede editar? Solo Admin
    public function update(User $user, Level $level)
    {
        return $user->isAdmin();
    }

    // ¿Quién puede borrar? Solo Admin
    public function delete(User $user, Level $level)
    {
        return $user->isAdmin();
    }
}