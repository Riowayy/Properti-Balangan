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
    public const PUBLIC_ICONS = [
        'Rumah' => 'o-home',
        'Kos' => 'o-building-office-2',
        'Tanah' => 'o-map',
        'Ruko' => 'o-building-storefront',
    ];

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
