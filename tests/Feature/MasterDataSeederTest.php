<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class MasterDataSeederTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_default_seeder_only_loads_idempotent_master_data(): void
    {
        $tables = ['districts', 'villages', 'property_categories', 'facilities'];
        $this->seed();

        $this->assertDatabaseCount('districts', 8);
        $this->assertDatabaseCount('villages', 157);
        $this->assertSame(154, DB::table('villages')->where('type', 'desa')->count());
        $this->assertSame(3, DB::table('villages')->where('type', 'kelurahan')->count());
        $this->assertSame(156, DB::table('villages')->where('is_active', true)->count());
        $this->assertDatabaseHas('villages', ['code' => '63.11.01.2020', 'name' => 'Wonorejo', 'is_active' => false]);
        $this->assertDatabaseHas('villages', ['code' => '63.11.01.2021', 'name' => 'Sumber Rejeki', 'is_active' => true]);
        $this->assertSame(['Kos', 'Ruko', 'Rumah', 'Tanah'], DB::table('property_categories')->orderBy('name')->pluck('name')->all());
        $this->assertSame(['AC', 'Akses Jalan', 'Angkutan Sampah', 'Dapur', 'Furniture', 'Garasi', 'Security', 'Wi-Fi'], DB::table('facilities')->orderBy('name')->pluck('name')->all());

        $villagesByDistrict = DB::table('villages')
            ->join('districts', 'districts.id', '=', 'villages.district_id')
            ->whereRaw('LEFT(villages.code, 8) = districts.code')
            ->groupBy('districts.code')
            ->orderBy('districts.code')
            ->selectRaw('districts.code, COUNT(*) AS total')
            ->pluck('total', 'code')
            ->all();

        $this->assertSame([
            '63.11.01' => 21,
            '63.11.02' => 24,
            '63.11.03' => 23,
            '63.11.04' => 18,
            '63.11.05' => 27,
            '63.11.06' => 16,
            '63.11.07' => 16,
            '63.11.08' => 12,
        ], $villagesByDistrict);

        $snapshot = [];
        foreach ($tables as $table) {
            $snapshot[$table] = DB::table($table)->orderBy('id')->get()->toJson();
        }

        $this->travel(1)->minutes();
        $this->seed();
        $this->travelBack();

        foreach ($tables as $table) {
            $this->assertSame($snapshot[$table], DB::table($table)->orderBy('id')->get()->toJson());
        }

        foreach (['users', 'property_owners', 'properties', 'property_images', 'facility_property', 'listing_reviews'] as $table) {
            $this->assertDatabaseEmpty($table);
        }
    }
}
