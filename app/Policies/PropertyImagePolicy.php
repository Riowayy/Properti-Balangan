<?php

namespace App\Policies;

use App\Models\PropertyImage;
use App\Models\User;

class PropertyImagePolicy
{
    public function view(User $user, PropertyImage $image): bool
    {
        return $image->property !== null && $user->can('view', $image->property);
    }
}
