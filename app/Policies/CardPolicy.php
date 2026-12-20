<?php

namespace App\Policies;

use App\Models\Card;
use App\Models\User;

class CardPolicy
{
    /**
     * Determine whether the user can view the given card.
     */
    public function view(User $user, Card $card): bool
    {
        return $user->id === (int) $card->user_id;
    }
}
