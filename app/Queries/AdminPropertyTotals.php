<?php

namespace App\Queries;

use App\Enums\AvailabilityStatus;
use App\Models\Property;

class AdminPropertyTotals
{
    public static function get(): array
    {
        $groups = Property::query()
            ->selectRaw('publication_status, COUNT(*) AS total')
            ->selectRaw('COUNT(CASE WHEN availability_status = ? THEN 1 END) AS rented', [AvailabilityStatus::Rented->value])
            ->groupBy('publication_status')
            ->toBase()
            ->get();

        return [
            'statuses' => $groups->pluck('total', 'publication_status')->all(),
            'total' => $groups->sum('total'),
            'rented' => $groups->sum('rented'),
            'visible' => Property::visibleToPublic()->count(),
        ];
    }
}
