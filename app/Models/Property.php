<?php

namespace App\Models;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\RentalPeriod;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['title', 'description', 'address', 'rental_price', 'rental_period', 'payment_terms'])]
class Property extends Model
{
    use SoftDeletes;

    protected $attributes = ['publication_status' => PublicationStatus::Draft->value];

    protected function casts(): array
    {
        return [
            'rental_price' => 'decimal:0',
            'rental_period' => RentalPeriod::class,
            'publication_status' => PublicationStatus::class,
            'availability_status' => AvailabilityStatus::class,
            'requested_availability_status' => AvailabilityStatus::class,
            'submission_version' => 'integer',
            'publication_consent_at' => 'datetime',
            'publication_consent_revoked_at' => 'datetime',
            'whatsapp_consent_at' => 'datetime',
            'whatsapp_consent_revoked_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function scopeVisibleToPublic(Builder $query): Builder
    {
        $now = now();

        return $query
            ->where('properties.publication_status', PublicationStatus::Published)
            ->where('properties.availability_status', AvailabilityStatus::Available)
            ->whereNull('properties.deleted_at')
            ->where('properties.published_at', '<=', $now)
            ->where('properties.publication_consent_at', '<=', $now)
            ->whereNull('properties.publication_consent_revoked_at')
            ->where('properties.whatsapp_consent_at', '<=', $now)
            ->whereNull('properties.whatsapp_consent_revoked_at')
            ->whereHas('owner', fn (Builder $owner) => $owner
                ->whereColumn('property_owners.whatsapp_number', 'properties.whatsapp_consented_number'));
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(PropertyOwner::class, 'property_owner_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PropertyCategory::class, 'property_category_id');
    }

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PropertyImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(PropertyImage::class)->where('sort_order', 1);
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(Facility::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ListingReview::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
