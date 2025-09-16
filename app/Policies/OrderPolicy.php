<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    /** Admins can view all; users can view their own */
    public function view(User $user, Order $order): bool
    {
        return (int) ($user->type ?? 0) === 1 || $order->user_id === $user->id;
    }

    /** Admins can list all orders; users list only their own (handled in controller/query) */
    public function viewAny(User $user): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }

    /** Users can create their own orders at checkout */
    public function create(User $user): bool
    {
        return true;
    }

    /** Only admins can update status/cancel/delete */
    public function update(User $user, Order $order): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }

    public function delete(User $user, Order $order): bool
    {
        return (int) ($user->type ?? 0) === 1;
    }
}
