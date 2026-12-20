<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class PropertyOwner extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }

    public function contactEmail(): ?string
    {
        return $this->user?->email ?? $this->email;
    }

    public function accountStatus(): string
    {
        return match ($this->user?->is_active) {
            true => 'active',
            false => 'inactive',
            default => 'unlinked',
        };
    }
}
