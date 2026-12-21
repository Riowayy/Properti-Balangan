<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        foreach (Facility::DEFAULT_ICONS as $name => $icon) {
            Facility::firstOrCreate(['catalog_key' => $name], ['name' => $name, 'icon' => $icon, 'is_active' => true]);
        }
    }
}
