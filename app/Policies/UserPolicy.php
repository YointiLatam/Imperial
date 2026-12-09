<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actual): bool
    {
        return $actual->isAdministrador();
    }

    public function create(User $actual): bool
    {
        return $actual->isAdministrador();
    }

    public function update(User $actual, User $usuario): bool
    {
        return $actual->isAdministrador();
    }

    public function delete(User $actual, User $usuario): bool
    {
        return $actual->isAdministrador() && ! $actual->is($usuario);
    }

    public function restore(User $actual, User $usuario): bool
    {
        return $actual->isAdministrador();
    }
}
