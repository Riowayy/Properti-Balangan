<?php

namespace App\Policies;

use App\Models\Facility;
use App\Models\PropertyCategory;
use App\Models\User;

class ReferenceDataPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function create(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function update(User $user, Facility|PropertyCategory $entry): bool
    {
        return $user->can('access-admin');
    }

    public function delete(User $user, Facility|PropertyCategory $entry): bool
    {
        return false;
    }
}
