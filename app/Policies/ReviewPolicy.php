<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

/**
 * Laravel finds this policy automatically because it is named after the
 * Review model. Use it with $this->authorize('update', $review) in
 * controllers and @can('delete', $review) in views.
 */
class ReviewPolicy
{
    /**
     * Only the author can edit their review.
     */
    public function update(User $user, Review $review): bool
    {
        return $user->id === $review->user_id;
    }

    /**
     * The author can delete their review, and admins can delete any
     * review (moderation).
     */
    public function delete(User $user, Review $review): bool
    {
        return $user->id === $review->user_id || $user->isAdmin();
    }
}
