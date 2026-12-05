<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class DomainSchemaTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_domain_foreign_keys_are_indexed_and_restrict_deletion(): void
    {
        $relations = [
            'users' => [],
            'districts' => [],
            'facilities' => [],
            'property_categories' => [],
            'villages' => ['district_id' => 'districts'],
            'property_owners' => ['user_id' => 'users'],
            'properties' => [
                'property_owner_id' => 'property_owners', 'property_category_id' => 'property_categories',
                'village_id' => 'villages', 'created_by' => 'users', 'updated_by' => 'users', 'deleted_by' => 'users',
            ],
            'property_images' => ['property_id' => 'properties'],
            'facility_property' => ['property_id' => 'properties', 'facility_id' => 'facilities'],
            'listing_reviews' => ['property_id' => 'properties', 'reviewed_by' => 'users'],
        ];

        foreach ($relations as $table => $expected) {
            $primary = $table === 'facility_property' ? ['property_id', 'facility_id'] : ['id'];
            $this->assertTrue(Schema::hasIndex($table, $primary, 'primary'));
            $keys = Schema::getForeignKeys($table);
            $this->assertCount(count($expected), $keys);

            foreach ($keys as $key) {
                [$column] = $key['columns'];
                $this->assertSame($expected[$column], $key['foreign_table']);
                $this->assertSame(['id'], $key['foreign_columns']);
                $this->assertSame('restrict', $key['on_delete']);
                $this->assertSame('properti_balangan_test', $key['foreign_schema']);
                $this->assertContains($column, array_column(array_column(Schema::getIndexes($table), 'columns'), 0));
            }
        }

        $this->assertTrue(Schema::hasIndex('properties', ['publication_status', 'availability_status', 'deleted_at']));
        $this->assertTrue(Schema::hasIndex('properties', ['rental_period', 'rental_price']));
        $this->assertTrue(Schema::hasIndex('villages', ['district_id', 'name']));
        $this->assertTrue(Schema::hasIndex('listing_reviews', ['property_id', 'created_at']));
    }

    public function test_account_and_region_constraints_allow_inactive_references_and_unlinked_owners(): void
    {
        $user = User::factory()->create();
        $this->assertRejected(fn () => DB::table('users')->where('id', $user->id)->update(['role' => 'ADMIN']), 4025);
        $this->assertRejected(fn () => DB::table('users')->where('id', $user->id)->update(['is_active' => 2]), 4025);

        $owner = ['name' => 'Pemilik uji', 'whatsapp_number' => '620001234567'];
        DB::table('property_owners')->insert([$owner, $owner]);
        DB::table('property_owners')->insert($owner + ['user_id' => $user->id]);
        $this->assertRejected(fn () => DB::table('property_owners')->insert($owner + ['user_id' => $user->id]), 1062);

        $district = DB::table('districts')->insertGetId(['code' => '63.11.99', 'name' => 'Kecamatan uji']);
        $village = ['district_id' => $district, 'code' => '63.11.99.2001', 'name' => 'Desa uji'];
        $this->assertRejected(fn () => DB::table('villages')->insert($village + ['type' => 'kelurahan']), 4025);
        $this->assertRejected(fn () => DB::table('villages')->insert(array_replace($village, ['district_id' => 0, 'type' => 'desa'])), 1452);
        $id = DB::table('villages')->insertGetId($village + ['type' => 'desa', 'is_active' => false]);
        $this->assertSame(0, (int) DB::table('villages')->where('id', $id)->value('is_active'));
        $this->assertRejected(fn () => DB::table('districts')->where('id', $district)->delete(), 1451);
    }

    public function test_offers_restrict_status_consent_media_and_review_data(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = DB::table('property_owners')->insertGetId(['name' => 'Pemilik uji', 'whatsapp_number' => '620001234567']);
        $category = DB::table('property_categories')->insertGetId(['name' => 'Kategori uji']);
        $district = DB::table('districts')->insertGetId(['code' => '63.11.99', 'name' => 'Kecamatan uji']);
        $village = DB::table('villages')->insertGetId([
            'district_id' => $district, 'code' => '63.11.99.2001', 'name' => 'Desa uji', 'type' => 'desa',
        ]);
        $property = [
            'property_owner_id' => $owner, 'property_category_id' => $category, 'village_id' => $village,
            'title' => 'Penawaran uji', 'description' => 'Deskripsi uji', 'address' => 'Alamat uji',
            'rental_price' => 1000000, 'rental_period' => 'monthly', 'created_by' => $admin->id, 'updated_by' => $admin->id,
        ];

        foreach ([
            ['rental_price' => 0],
            ['rental_period' => 'daily'],
            ['address' => " \t\n"],
            ['publication_status' => 'PUBLISHED'],
            ['publication_status' => 'pending', 'submission_version' => 1],
            ['publication_status' => 'published', 'availability_status' => 'available', 'published_at' => now()],
            ['publication_consent_at' => now(), 'publication_consent_note' => null],
            ['whatsapp_consent_revoked_at' => now()],
            ['deleted_at' => now()],
        ] as $invalid) {
            $this->assertRejected(fn () => DB::table('properties')->insert(array_replace($property, $invalid)), 4025);
        }

        $id = DB::table('properties')->insertGetId($property);
        DB::table('properties')->where('id', $id)->update([
            'publication_status' => 'published', 'availability_status' => 'available', 'published_at' => now(),
            'publication_consent_at' => now(), 'publication_consent_note' => 'Persetujuan uji',
            'whatsapp_consent_at' => now(), 'whatsapp_consent_note' => 'Kontak uji', 'whatsapp_consented_number' => '620001234567',
        ]);
        DB::table('properties')->where('id', $id)->update(['deleted_at' => now(), 'deleted_by' => $admin->id]);
        $this->assertDatabaseHas('properties', ['id' => $id, 'deleted_by' => $admin->id]);
        $this->assertRejected(fn () => DB::table('property_categories')->where('id', $category)->delete(), 1451);

        $photo = ['property_id' => $id, 'image_path' => 'test/photo.jpg'];
        DB::table('property_images')->insert($photo + ['sort_order' => 1]);
        $this->assertRejected(fn () => DB::table('property_images')->insert($photo + ['sort_order' => 1]), 1062);
        $this->assertRejected(fn () => DB::table('property_images')->insert($photo + ['sort_order' => 6]), 4025);
        $this->assertRejected(fn () => DB::table('properties')->where('id', $id)->delete(), 1451);

        $facility = DB::table('facilities')->insertGetId(['name' => 'Fasilitas uji']);
        $pivot = ['property_id' => $id, 'facility_id' => $facility];
        DB::table('facility_property')->insert($pivot);
        $this->assertRejected(fn () => DB::table('facility_property')->insert($pivot), 1062);

        $review = ['property_id' => $id, 'reviewed_by' => $admin->id, 'created_at' => now()];
        $this->assertRejected(fn () => DB::table('listing_reviews')->insert($review + [
            'review_type' => 'owner_submission', 'decision' => 'revision_required', 'submission_version' => 1,
        ]), 4025);
        $submission = $review + ['review_type' => 'owner_submission', 'decision' => 'approved', 'submission_version' => 1];
        DB::table('listing_reviews')->insert($submission);
        $this->assertRejected(fn () => DB::table('listing_reviews')->insert($submission), 1062);
        $direct = $review + ['review_type' => 'admin_direct', 'decision' => 'approved'];
        DB::table('listing_reviews')->insert([$direct, $direct]);
        $this->assertDatabaseCount('listing_reviews', 3);
    }

    private function assertRejected(callable $statement, int $mariaDbError): void
    {
        try {
            $statement();
        } catch (QueryException $exception) {
            $this->assertSame($mariaDbError, (int) $exception->errorInfo[1]);

            return;
        }

        $this->fail("Expected MariaDB error {$mariaDbError}.");
    }
}
