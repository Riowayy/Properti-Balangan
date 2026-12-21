<?php

namespace Database\Seeders;

use App\Models\PropertyCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $lines = file(__DIR__.'/balangan.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            throw new \RuntimeException('Unable to read the Balangan reference data.');
        }

        $districts = [];
        $villages = [];
        $timestamp = now();
        $timestamps = ['created_at' => $timestamp, 'updated_at' => $timestamp];

        foreach (array_slice($lines, 1) as $line) {
            [$code, $name] = str_getcsv($line, escape: '');
            if (strlen($code) === 8) {
                $districts[] = ['code' => $code, 'name' => $name] + $timestamps;

                continue;
            }

            $villages[] = [
                'code' => $code,
                'name' => $name,
                'type' => str_starts_with(substr($code, -4), '1') ? 'kelurahan' : 'desa',
                'is_active' => $code !== '63.11.01.2020',
            ] + $timestamps;
        }

        DB::transaction(function () use ($districts, $villages): void {
            DB::table('districts')->upsert($districts, ['code'], ['name']);
            $districtIds = DB::table('districts')->pluck('id', 'code');

            $villages = array_map(function (array $village) use ($districtIds): array {
                $village['district_id'] = $districtIds->get(substr($village['code'], 0, 8));

                return $village;
            }, $villages);
            DB::table('villages')->upsert($villages, ['code'], ['district_id', 'name', 'type', 'is_active']);

            foreach (PropertyCategory::DEFAULT_ICONS as $name => $icon) {
                PropertyCategory::firstOrCreate(['catalog_key' => $name], ['name' => $name, 'icon' => $icon, 'is_active' => true]);
            }
            $this->call(FacilitySeeder::class);
        });
    }
}
