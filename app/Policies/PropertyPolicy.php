<?php

namespace App\Policies;

use App\Enums\PublicationStatus;
use App\Models\Property;
use App\Models\User;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('access-admin') || $this->hasOwnerIdentity($user);
    }

    public function view(User $user, Property $property): bool
    {
        return ! $property->trashed() && ($user->can('access-admin') || $this->owns($user, $property));
    }

    public function create(User $user): bool
    {
        return $user->can('access-admin') || $this->hasOwnerIdentity($user);
    }

    public function update(User $user, Property $property): bool
    {
        if ($property->trashed()) {
            return false;
        }

        return $user->can('access-admin') || (
            in_array($property->publication_status, [PublicationStatus::Draft, PublicationStatus::RevisionRequired], true)
            && $this->owns($user, $property)
        );
    }

    public function submit(User $user, Property $property): bool
    {
        return ! $property->trashed()
            && in_array($property->publication_status, [PublicationStatus::Draft, PublicationStatus::RevisionRequired, PublicationStatus::Published], true)
            && $this->owns($user, $property);
    }

    public function review(User $user, Property $property): bool
    {
        return $this->publish($user, $property) && $property->publication_status === PublicationStatus::Pending;
    }

    public function publish(User $user, Property $property): bool
    {
        return ! $property->trashed() && $user->can('access-admin');
    }

    public function delete(User $user, Property $property): bool
    {
        return ! $property->trashed() && $user->can('access-admin');
    }

    private function hasOwnerIdentity(User $user): bool
    {
        return $user->can('access-owner') && $user->propertyOwner()->exists();
    }

    private function owns(User $user, Property $property): bool
    {
        return $user->can('access-owner')
            && $property->owner()->where('user_id', $user->getKey())->exists();
    }
}
