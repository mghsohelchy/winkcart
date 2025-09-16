<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Product;

class ProductPolicy
{
    /** Anyone may view listing/detail */
    public function viewAny(?User $user): bool { return true; }
    public function view(?User $user, Product $product): bool { return true; }

    /** Only admins may create/update/delete */
    public function create(User $user): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }

    public function update(User $user, Product $product): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }

    public function delete(User $user, Product $product): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }
}
