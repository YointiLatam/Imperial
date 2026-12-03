<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actual): bool
    {
        return $actual->isSuperadmin();
    }

    public function create(User $actual): bool
    {
        return $actual->isSuperadmin();
    }

    public function update(User $actual, User $usuario): bool
    {
        return $actual->isSuperadmin();
    }

    public function delete(User $actual, User $usuario): bool
    {
        return $actual->isSuperadmin() && ! $actual->is($usuario);
    }
}
