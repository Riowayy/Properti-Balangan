<?php

namespace App\Models;

use App\Policies\ReferenceDataPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name'])]
#[UsePolicy(ReferenceDataPolicy::class)]
class Facility extends Model
{
    public const DEFAULT_ICONS = [
        'Garasi' => 'o-home-modern', 'Wi-Fi' => 'o-wifi', 'Dapur' => 'o-fire', 'AC' => 'o-sun',
        'Furniture' => 'o-archive-box', 'Akses Jalan' => 'o-map', 'Security' => 'o-shield-check', 'Angkutan Sampah' => 'o-trash',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('facilities.is_active', true);
    }

    public function properties(): BelongsToMany
    {
        return $this->belongsToMany(Property::class);
    }
}
