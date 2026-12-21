<?php

namespace App\Queries;

use App\Enums\RentalPeriod;
use App\Models\Property;
use Illuminate\Database\Eloquent\Builder;

class PublicPropertyMap
{
    public function get(?string $districtCode = null, ?string $villageCode = null, ?int $categoryId = null, ?RentalPeriod $period = null, ?int $minimum = null, ?int $maximum = null): array
    {
        $properties = Property::visibleToPublic()
            ->with(['category:id,name,catalog_key,icon', 'village:id,district_id,code,name', 'village.district:id,code,name', 'primaryImage:id,property_id'])
            ->when($districtCode !== null, fn (Builder $query) => $query
                ->whereHas('village.district', fn (Builder $district) => $district->where('code', $districtCode)))
            ->when($villageCode !== null, fn (Builder $query) => $query
                ->whereHas('village', fn (Builder $village) => $village->where('code', $villageCode)))
            ->when($categoryId !== null, fn (Builder $query) => $query->where('property_category_id', $categoryId))
            ->when($period !== null, fn (Builder $query) => $query->where('rental_period', $period)
                ->when($minimum !== null, fn (Builder $query) => $query->where('rental_price', '>=', $minimum))
                ->when($maximum !== null, fn (Builder $query) => $query->where('rental_price', '<=', $maximum)))
            ->latest('published_at')->latest('id')
            ->get([
                'id', 'title', 'property_category_id', 'village_id', 'latitude', 'longitude',
                'location_is_demo', 'location_consent_at', 'location_consent_revoked_at',
                'location_consented_latitude', 'location_consented_longitude',
                'rental_price', 'rental_period', 'bedrooms', 'bathrooms',
            ]);

        $markers = [];
        $listings = [];
        foreach ($properties as $property) {
            $coordinates = $property->publicCoordinates();
            $listing = [
                'id' => $property->id,
                'title' => $property->title,
                'category' => $property->category->name,
                'category_key' => $property->category->catalog_key,
                'category_icon' => $property->category->icon,
                'place' => $property->village->name.', '.$property->village->district->name,
                'price' => 'Rp '.number_format((int) $property->rental_price, 0, ',', '.').' / '.($property->rental_period === RentalPeriod::Monthly ? 'bulan' : 'tahun'),
                'photo' => $property->primaryImage ? route('catalog.photo', [$property, $property->primaryImage]) : null,
                'detail' => route('catalog.show', $property),
                'mapped' => $coordinates !== null,
            ] + $property->roomCounts();
            $listings[] = $listing;
            if ($coordinates !== null) {
                $markers[] = $coordinates + $listing + [
                    'village_code' => $property->village->code,
                    'district_code' => $property->village->district->code,
                    'illustrative' => $property->location_is_demo,
                ];
            }
        }

        return [
            'listings' => $listings,
            'markers' => $markers,
            'summary' => [
                'total' => $properties->count(),
                'mapped' => count($markers),
                'by_category' => $properties->countBy('category.name')->all(),
                'by_district' => $properties->countBy('village.district.code')->all(),
                'by_village' => $properties->countBy('village.code')->all(),
            ],
        ];
    }
}
