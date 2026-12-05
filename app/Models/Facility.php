<?php

namespace App\Models;

use App\Policies\ReferenceDataPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name'])]
#[UsePolicy(ReferenceDataPolicy::class)]
class Facility extends Model
{
    public const CATALOG_NAMES = ['Garasi', 'Wi-Fi', 'Dapur', 'AC', 'Furniture', 'Akses Jalan', 'Security', 'Angkutan Sampah'];

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class);
    }
}
