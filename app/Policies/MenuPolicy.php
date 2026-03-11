<?php

namespace App\Policies;

use App\Models\Menu;
use App\Models\User;

class MenuPolicy
{
    public function manage(User $user, Menu $menu): bool
    {
        return $user->isPenjual() && $user->stand_id === $menu->stand_id;
    }
}
