<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function view(User $user, User $account): bool
    {
        return $user->can('access-admin') || ($user->can('access-owner') && $user->is($account));
    }

    public function updateProfile(User $user, User $account): bool
    {
        return $user->is($account) && ($user->can('access-admin') || $user->can('access-owner'));
    }

    public function create(User $user): bool
    {
        return $user->can('access-admin');
    }

    public function resetPassword(User $user, User $account): bool
    {
        return $user->can('access-admin') && $account->role === UserRole::Owner;
    }

    public function deactivate(User $user, User $account): bool
    {
        return $user->can('access-admin') && $account->role === UserRole::Owner;
    }
}
