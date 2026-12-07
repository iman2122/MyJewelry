<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    // Display all products
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Display a specific product
    public function view(User $user, Product $product): bool
    {
        return true;
    }

    // Create a product
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Update a product
    public function update(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }

    // Delete a product
    public function delete(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }

    public function restore(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }

    public function forceDelete(User $user, Product $product): bool
    {
        return $user->role === 'admin';
    }
}
