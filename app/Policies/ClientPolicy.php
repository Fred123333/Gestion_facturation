<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isAccountant();
    }

    public function view(User $user, Client $client): bool
    {
        return $user->isAdmin() || $user->isAccountant();
    }

    public function create(User $user): bool
    {
        return $user->isAccountant();
    }

    public function update(User $user, Client $client): bool
    {
        return $user->isAccountant();
    }

    public function delete(User $user, Client $client): bool
    {
        return $user->isAccountant();
    }
}
