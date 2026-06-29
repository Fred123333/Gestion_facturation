<?php

namespace App\Policies;

use App\Models\User;

/** Seul l'administrateur gère les comptes utilisateurs. */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $target): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $target): bool
    {
        // L'administrateur ne peut pas se supprimer lui-même.
        return $user->isAdmin() && $user->id !== $target->id;
    }
}
