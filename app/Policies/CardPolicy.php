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
        return $this->owns($user, $card);
    }

    /**
     * Determine whether the user can update the given card.
     */
    public function update(User $user, Card $card): bool
    {
        return $this->owns($user, $card);
    }

    /**
     * Determine whether the user can delete the given card.
     */
    public function delete(User $user, Card $card): bool
    {
        return $this->owns($user, $card);
    }

    /**
     * Determine whether the user owns the given card.
     */
    private function owns(User $user, Card $card): bool
    {
        return $user->id === (int) $card->user_id;
    }
}
