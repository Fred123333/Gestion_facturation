<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAccountant() || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAccountant();
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isAccountant();
    }

    public function delete(User $user, Product $product): bool
    {
        return $user->isAccountant();
    }
}
