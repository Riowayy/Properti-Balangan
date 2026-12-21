<?php

namespace App\Models;

use App\Policies\ReferenceDataPolicy;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
#[UsePolicy(ReferenceDataPolicy::class)]
class PropertyCategory extends Model
{
    public const DEFAULT_ICONS = [
        'Rumah' => 'o-home',
        'Kos' => 'o-building-office-2',
        'Tanah' => 'o-map',
        'Ruko' => 'o-building-storefront',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public static function publicOptions(): Collection
    {
        return static::query()->active()->orderBy('id')->get();
    }

    public function supportsRooms(): bool
    {
        return in_array($this->catalog_key, ['Rumah', 'Kos', 'Ruko'], true);
    }

    public function cover(): ?string
    {
        return match ($this->catalog_key) {
            'Rumah' => 'rumah-modern.webp',
            'Kos' => 'kos.webp',
            'Tanah' => 'tanah.webp',
            'Ruko' => 'ruko.webp',
            default => null,
        };
    }

    public function properties(): HasMany
    {
        return $this->hasMany(Property::class);
    }
}
