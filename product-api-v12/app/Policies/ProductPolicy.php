<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProductPolicy
{
    /**
     * Grant all privileges to admins before specific rules are evaluated.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null; // Fall through to standard rules for standard users
    }

       
    public function viewAny(?User $user): bool
    {
        return true; // Allow anyone to view product list
    }

    /**
     * Determine whether a user can view a specific product.
     */
    public function view(?User $user, Product $product): bool
    {
        return true; // Allow anyone to view a single product
    }


    public function create(User $user): bool
    {
        return true; // All authenticated users can create products
    }

    public function update(User $user, Product $product): bool
    {
        // Standard users can only update their own products
        return (string)$user->_id === (string)$product->user_id;
    }

    public function delete(User $user, Product $product): bool
    {
        // Standard users can only delete their own products
        return (string)$user->_id === (string)$product->user_id;
    }
}