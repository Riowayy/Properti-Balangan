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
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

#[Fillable(['title', 'description', 'address', 'rental_price', 'rental_period', 'payment_terms'])]
class Property extends Model
{
    use SoftDeletes;

    public const DEMO_PREFIX = '[TEMP-DEMO-P01-P03]';

    protected $attributes = ['publication_status' => PublicationStatus::Draft->value];

    protected $hidden = [
        'latitude', 'longitude', 'location_is_demo', 'location_consent_at', 'location_consent_note',
        'location_consent_revoked_at', 'location_consented_latitude', 'location_consented_longitude',
    ];

    protected function casts(): array
    {
        return [
            'rental_price' => 'decimal:0',
            'bedrooms' => 'integer',
            'bathrooms' => 'integer',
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
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
            'location_consented_latitude' => 'decimal:6',
            'location_consented_longitude' => 'decimal:6',
            'location_consent_at' => 'datetime',
            'location_consent_revoked_at' => 'datetime',
            'location_is_demo' => 'boolean',
        ];
    }

    public function setRoomCounts(mixed $bedrooms, mixed $bathrooms): void
    {
        $rules = $this->categorySupportsRooms()
            ? ['nullable', 'integer', 'min:0', 'max:65535']
            : ['prohibited'];

        $values = Validator::validate(compact('bedrooms', 'bathrooms'), [
            'bedrooms' => $rules,
            'bathrooms' => $rules,
        ], [
            '*.prohibited' => 'Spesifikasi kamar hanya berlaku untuk rumah, kos, dan ruko.',
        ], ['bedrooms' => 'kamar tidur', 'bathrooms' => 'kamar mandi']);

        $this->bedrooms = filled($values['bedrooms'] ?? null) ? (int) $values['bedrooms'] : null;
        $this->bathrooms = filled($values['bathrooms'] ?? null) ? (int) $values['bathrooms'] : null;
    }

    /** @return array{bedrooms: ?int, bathrooms: ?int} */
    public function roomCounts(): array
    {
        $eligible = $this->categorySupportsRooms();

        return [
            'bedrooms' => $eligible ? $this->bedrooms : null,
            'bathrooms' => $eligible ? $this->bathrooms : null,
        ];
    }

    private function categorySupportsRooms(): bool
    {
        if ($this->isDirty('property_category_id')) {
            $this->unsetRelation('category');
        }

        return $this->category?->supportsRooms() ?? false;
    }

    public function setLocationCoordinates(mixed $latitude, mixed $longitude): void
    {
        Validator::validate(compact('latitude', 'longitude'), [
            'latitude' => ['required_with:longitude', 'nullable', 'numeric', 'decimal:0,6', 'between:-90,90'],
            'longitude' => ['required_with:latitude', 'nullable', 'numeric', 'decimal:0,6', 'between:-180,180'],
        ]);

        $this->latitude = $latitude === '' ? null : $latitude;
        $this->longitude = $longitude === '' ? null : $longitude;

        if ($this->isDirty(['latitude', 'longitude'])) {
            $this->location_consent_at = null;
            $this->location_consent_note = null;
            $this->location_consent_revoked_at = null;
            $this->location_consented_latitude = null;
            $this->location_consented_longitude = null;
            $this->location_is_demo = false;
        }
    }

    public function recordLocationConsent(string $source): void
    {
        $source = trim($source);
        if ($source === '' || $this->latitude === null || $this->longitude === null) {
            throw ValidationException::withMessages(['location_consent' => 'Koordinat lengkap dan sumber persetujuan wajib diisi.']);
        }

        $this->location_consent_note = $source;
        $this->location_consent_at = now();
        $this->location_consent_revoked_at = null;
        $this->location_consented_latitude = $this->latitude;
        $this->location_consented_longitude = $this->longitude;
    }

    /** @return array{latitude: float, longitude: float}|null */
    public function publicCoordinates(): ?array
    {
        if ($this->latitude === null || $this->longitude === null
            || $this->location_consent_at === null || $this->location_consent_at->isFuture()
            || $this->location_consent_revoked_at !== null
            || $this->latitude !== $this->location_consented_latitude
            || $this->longitude !== $this->location_consented_longitude
            || ($this->location_is_demo && ! app()->environment('local'))) {
            return null;
        }

        return ['latitude' => (float) $this->latitude, 'longitude' => (float) $this->longitude];
    }

    public function hasPublicationConsent(): bool
    {
        return $this->publication_consent_at !== null && ! $this->publication_consent_at->isFuture()
            && $this->publication_consent_revoked_at === null;
    }

    public function hasWhatsappConsent(): bool
    {
        return $this->whatsapp_consent_at !== null && ! $this->whatsapp_consent_at->isFuture()
            && $this->whatsapp_consent_revoked_at === null && $this->whatsapp_consented_number !== null
            && $this->whatsapp_consented_number === $this->owner?->whatsapp_number;
    }

    public function scopeMatchingTitleOrOwner(Builder $query, string $term): Builder
    {
        $pattern = '%'.addcslashes($term, '\\%_').'%';

        return $query->where(fn (Builder $match) => $match->where('title', 'like', $pattern)
            ->orWhereHas('owner', fn (Builder $owner) => $owner->where('name', 'like', $pattern)));
    }

    public function scopeVisibleToPublic(Builder $query): Builder
    {
        $now = now();

        return $query
            ->when(! app()->environment('local'), fn (Builder $query) => $query
                ->where('properties.location_is_demo', false)
                ->where('properties.title', 'not like', self::DEMO_PREFIX.'%'))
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
