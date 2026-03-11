<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function manage(User $user, Order $order): bool
    {
        return $user->isPenjual() && $user->stand_id === $order->stand_id;
    }
}
