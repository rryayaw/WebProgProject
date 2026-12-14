<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserGame;

/**
 * A backlog is private to its owner: nobody else, not even an admin,
 * can change or remove someone's backlog entries.
 */
class UserGamePolicy
{
    public function update(User $user, UserGame $userGame): bool
    {
        return $user->id === $userGame->user_id;
    }

    public function delete(User $user, UserGame $userGame): bool
    {
        return $user->id === $userGame->user_id;
    }
}
