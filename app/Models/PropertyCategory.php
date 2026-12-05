<?php

namespace App\Models;

use App\Policies\ReferenceDataPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
#[UsePolicy(ReferenceDataPolicy::class)]
class PropertyCategory extends Model
{
    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
