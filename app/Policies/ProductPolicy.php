<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isSeller();
    }

    public function view(User $user, Product $product): bool
    {
        return $user->isSeller() && $product->stall_id === $user->stall_id;
    }

    public function create(User $user): bool
    {
        return $user->isSeller() && (bool) $user->stall_id;
    }

    public function update(User $user, Product $product): bool
    {
        return $user->isSeller() && $product->stall_id === $user->stall_id;
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
