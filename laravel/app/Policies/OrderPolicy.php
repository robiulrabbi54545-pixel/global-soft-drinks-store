<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isActive();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || ($order->user_id !== null && (int) $order->user_id === (int) $user->id);
    }

    public function cancel(User $user, Order $order): bool
    {
        if (! $order->canCancel()) {
            return false;
        }

        return $user->isAdmin() || ($order->user_id !== null && (int) $order->user_id === (int) $user->id);
    }

    public function update(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
