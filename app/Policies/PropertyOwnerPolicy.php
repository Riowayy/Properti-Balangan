<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\PropertyOwner;
use App\Models\User;

class PropertyOwnerPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function view(User $user, PropertyOwner $owner): bool
    {
        return $user->can('access-admin') || ($user->can('access-owner') && $owner->user_id === $user->getKey());
    }

    public function create(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function update(User $user, PropertyOwner $owner): bool
    {
        return $user->can('access-admin');
    }

    public function linkAccount(User $user, PropertyOwner $owner, User $account): bool
    {
        return $user->can('access-admin') && $account->role === UserRole::Owner;
    }
}
