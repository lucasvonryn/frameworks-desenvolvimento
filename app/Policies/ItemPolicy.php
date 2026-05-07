<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function update(User $user, Item $item): bool
    {
        return $user->role === 'admin' || $item->user_id === $user->id;
    }

    public function delete(User $user, Item $item): bool
    {
        return $user->role === 'admin' || $item->user_id === $user->id;
    }
}

