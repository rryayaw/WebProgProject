<?php

namespace App\Policies;

use App\Models\User;
use App\Models\UserGame;

// Backlogs are private: not even admins can change them.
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
