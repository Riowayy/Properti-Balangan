<?php

namespace App\Policies;

use App\Models\ListingReview;
use App\Models\User;

class ListingReviewPolicy
{
    public function view(User $user, ListingReview $review): bool
    {
        return $review->property !== null && $user->can('view', $review->property);
    }
}
