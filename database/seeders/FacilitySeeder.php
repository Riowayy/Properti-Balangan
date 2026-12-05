<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $facilities = array_map(fn (string $name): array => [
            'name' => $name,
            'created_at' => $now,
            'updated_at' => $now,
        ], Facility::CATALOG_NAMES);

        DB::table('facilities')->upsert($facilities, ['name'], ['name']);
    }
}
