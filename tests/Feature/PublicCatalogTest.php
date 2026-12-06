<?php

namespace Tests\Feature;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\RentalPeriod;
use App\Enums\UserRole;
use App\Livewire\PropertyExplorer;
use App\Models\District;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use App\Queries\PublicPropertyMap;
use Database\Seeders\FacilitySeeder;
use Database\Seeders\TemporaryDemoSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class PublicCatalogTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    private User $admin;

    private PropertyOwner $owner;

    private Village $village;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->owner = PropertyOwner::forceCreate(['name' => 'Pemilik uji', 'whatsapp_number' => '628123456789']);
        $this->village = Village::whereHas('district', fn ($district) => $district->where('name', 'Paringin'))
            ->where('is_active', true)->firstOrFail();
    }

    public function test_public_catalog_detail_contact_and_photos_share_the_same_scope(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('photos/catalog.webp', file_get_contents(public_path('images/beranda/rumah-modern.webp')));
        $visible = $this->offer('Rumah tampil');
        $image = $visible->images()->forceCreate(['image_path' => 'photos/catalog.webp', 'sort_order' => 1]);

        foreach ([
            ['publication_status' => PublicationStatus::Draft],
            ['publication_status' => PublicationStatus::Pending, 'submission_version' => 1],
            ['publication_status' => PublicationStatus::RevisionRequired, 'submission_version' => 1],
            ['availability_status' => AvailabilityStatus::Rented],
            ['deleted_at' => now(), 'deleted_by' => $this->admin->id],
            ['publication_consent_revoked_at' => now()],
            ['whatsapp_consent_revoked_at' => now()],
            ['whatsapp_consented_number' => '628123456700'],
            ['whatsapp_consent_at' => now()->addDay()],
        ] as $index => $attributes) {
            $hidden = $this->offer('Penawaran privat '.$index, $attributes);
            $photo = $hidden->images()->forceCreate(['image_path' => 'photos/catalog.webp', 'sort_order' => 1]);
            $this->get(route('catalog.show', $hidden))->assertNotFound();
            $this->get(route('catalog.photo', [$hidden, $photo]))->assertNotFound();
            $this->get(route('catalog.photo', [$visible, $photo]))->assertNotFound();
            $this->get(route('catalog.contact', $hidden))->assertNotFound();
        }

        $this->get(route('catalog.index'))->assertOk()
            ->assertSeeText($visible->title)->assertDontSeeText('Penawaran privat');
        $this->get(route('catalog.show', $visible))->assertOk()->assertSeeText($visible->title);
        $detailUrl = route('catalog.show', ['property' => $visible->id, 'q' => 'Rumah tampil', 'period' => 'bulan']);
        $this->get($detailUrl)->assertOk()
            ->assertSee('catalog-detail-breadcrumbs', false)
            ->assertSee('catalog-gallery-stage', false)
            ->assertSee('catalog-photo-dialog', false)
            ->assertSeeText($this->owner->name)
            ->assertSeeText('Fasilitas')
            ->assertSee('q=Rumah%20tampil&amp;period=bulan', false);
        for ($order = 2; $order <= 5; $order++) {
            $visible->images()->forceCreate(['image_path' => 'photos/catalog-'.$order.'.webp', 'sort_order' => $order]);
        }
        $this->get(route('catalog.show', $visible))->assertOk()
            ->assertSee('Tampilkan foto 5', false)
            ->assertSee('Foto berikutnya', false);
        $this->get(route('catalog.photo', [$visible, $image]))->assertOk()
            ->assertHeader('Content-Type', 'image/webp')->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('catalog.contact', $visible))->assertRedirect('https://wa.me/628123456789');
    }

    public function test_home_shows_six_latest_public_listings_and_excludes_demo_records_outside_local(): void
    {
        foreach (range(1, 7) as $index) {
            $this->offer('Pilihan uji '.$index, ['published_at' => now()->subMinutes(8 - $index)]);
        }
        $demo = $this->offer(Property::DEMO_PREFIX.' Uji');
        $draft = $this->offer('Draf terbaru', ['publication_status' => PublicationStatus::Draft]);
        $image = $demo->images()->forceCreate(['image_path' => 'photos/demo.webp', 'sort_order' => 1]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(array_map(fn ($index) => 'Pilihan uji '.$index, range(7, 2)))
            ->assertDontSeeText('Pilihan uji 1')->assertDontSeeText($draft->title)->assertDontSeeText($demo->title);
        $this->get(route('catalog.index'))->assertOk()->assertDontSeeText($demo->title);
        $this->get(route('catalog.show', $demo))->assertNotFound();
        $this->get(route('catalog.photo', [$demo, $image]))->assertNotFound();
        $this->get(route('catalog.contact', $demo))->assertNotFound();
    }

    public function test_demo_cleanup_keeps_real_records_that_share_the_prefix(): void
    {
        Storage::fake('local');
        $real = $this->offer(Property::DEMO_PREFIX.' Data asli');
        $this->app->instance('env', 'local');
        try {
            $seeder = new TemporaryDemoSeeder;
            $seeder->run();
            $this->assertSame(12, Property::where('location_is_demo', true)->count());
            $seeder->run();
            $this->assertSame(12, Property::where('location_is_demo', true)->count());
            $seeder->cleanup();
            $this->assertSame(0, Property::withTrashed()->where('location_is_demo', true)->count());
            $this->assertModelExists($real);
            $this->assertSame([], Storage::disk('local')->allFiles('temporary-demo'));
        } finally {
            $this->app->instance('env', 'testing');
        }
    }

    public function test_filters_combine_and_price_can_only_be_compared_within_a_period(): void
    {
        $cheap = $this->offer('Rumah uji A', ['rental_price' => 1500000]);
        $expensive = $this->offer('Rumah uji B', ['rental_price' => 2750000]);
        $annual = $this->offer('Rumah uji tahunan', ['rental_period' => RentalPeriod::Yearly, 'rental_price' => 1700000]);
        $withoutWifi = $this->offer('Rumah uji tanpa Wifi');
        $garage = Facility::where('name', 'Garasi')->sole();
        $wifi = Facility::where('name', 'Wi-Fi')->sole();
        $legacy = Facility::create(['name' => 'Parkir']);

        foreach ([$cheap, $expensive, $annual] as $property) {
            $property->facilities()->attach([$garage->id, $wifi->id, $legacy->id]);
        }
        $withoutWifi->facilities()->attach($garage);
        $this->seed(FacilitySeeder::class);
        $this->assertDatabaseHas('facility_property', ['property_id' => $cheap->id, 'facility_id' => $legacy->id]);

        $filters = [
            'q' => 'Rumah uji', 'category' => 'Rumah', 'district' => $this->village->district->name, 'village' => $this->village->id,
            'period' => 'bulan', 'min_price' => 1400000, 'max_price' => 3000000, 'facilities' => ['Garasi', 'Wi-Fi'],
        ];

        $this->get(route('catalog.index', $filters + ['sort' => 'latest']))->assertOk()
            ->assertViewHas('properties', fn ($items) => $items->getCollection()->modelKeys() === [$expensive->id, $cheap->id]);

        foreach (['price_asc' => [$cheap->id, $expensive->id], 'price_desc' => [$expensive->id, $cheap->id]] as $sort => $expected) {
            $response = $this->get(route('catalog.index', $filters + ['sort' => $sort]))->assertOk();
            $this->assertSame($expected, $response->viewData('properties')->getCollection()->modelKeys());
            $response->assertDontSeeText('Parkir')->assertDontSeeText($annual->title);
        }

        $other = District::whereKeyNot($this->village->district_id)->firstOrFail();
        $this->get(route('catalog.index', ['district' => $other->name, 'village' => $this->village->id]))->assertUnprocessable();
        $this->get(route('catalog.index', ['min_price' => 100]))->assertUnprocessable()->assertSeeText('Pilih periode');
        $this->get(route('catalog.index', ['sort' => 'price_desc']))->assertUnprocessable();
        $this->get(route('catalog.index', ['period' => 'bulan', 'min_price' => 20, 'max_price' => 10]))
            ->assertUnprocessable()->assertSeeText('Harga maksimum harus sama dengan atau lebih besar dari harga minimum.');
        $this->get(route('catalog.index', ['q' => 'Rumah uji', 'period' => 'bulan', 'min_price' => 1.5, 'max_price' => 3000000]))
            ->assertUnprocessable()->assertSeeText('Harga minimum harus berupa bilangan rupiah bulat yang valid.')
            ->assertViewHas('priceInputs', ['min_price' => '1.5', 'max_price' => '3000000'])
            ->assertViewHas('filters', fn (array $values) => $values['q'] === 'Rumah uji' && $values['period'] === 'bulan');
        $this->get(route('catalog.index', ['facilities' => ['Parkir']]))->assertUnprocessable();
    }

    public function test_public_room_counts_keep_zero_omit_unknown_and_reject_land_specifications(): void
    {
        $home = $this->offer('Rumah spesifikasi uji');
        $home->setRoomCounts('0', null);
        $home->setLocationCoordinates(-2.33, 115.47);
        $home->recordLocationConsent('Uji');
        $home->save();
        $land = $this->offer('Tanah spesifikasi uji', ['property_category_id' => PropertyCategory::where('name', 'Tanah')->sole()->id]);
        $this->assertSame(['bedrooms' => 0, 'bathrooms' => null], $home->refresh()->roomCounts());
        $this->assertSame(['bedrooms' => null, 'bathrooms' => null], $land->roomCounts());

        foreach ([[$home, -1], [$home, 1.5], [$home, 65536], [$land, 0]] as [$property, $count]) {
            try {
                $property->setRoomCounts($count, null);
                $this->fail('Spesifikasi kamar tidak valid diterima.');
            } catch (ValidationException $exception) {
                $this->assertArrayHasKey('bedrooms', $exception->errors());
            }
        }

        $this->get(route('catalog.show', ['property' => $home, 'sort' => 'price_asc', 'period' => 'bulan']))
            ->assertOk()->assertSeeText('Detail Properti')->assertSeeText('Spesifikasi Properti')
            ->assertSeeInOrder(['Spesifikasi Properti', 'Deskripsi properti'])
            ->assertSeeText('0 kamar tidur')->assertDontSeeText('kamar mandi')
            ->assertSee('sort=price_asc&amp;period=bulan', false);
        $this->get(route('catalog.show', $land))->assertOk()->assertDontSeeText('Spesifikasi Properti');
        $this->get(route('catalog.index'))->assertOk()->assertSeeText('0 kamar tidur');
        $this->get(route('region'))->assertOk()->assertSeeText('0 kamar tidur');
        $marker = (new PublicPropertyMap)->get()['markers'][0];
        $this->assertSame(0, $marker['bedrooms']);
        $this->assertNull($marker['bathrooms']);
    }

    public function test_catalog_paginates_nine_items_and_preserves_search_and_home_filter_integration(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->offer('Hunian halaman '.$i);
        }

        $response = $this->get(route('catalog.index', ['q' => 'Hunian halaman']))->assertOk();
        $pagination = $response->viewData('properties');
        $this->assertSame(9, $pagination->count());
        $this->assertSame(10, $pagination->total());
        $this->assertStringContainsString('q=Hunian%20halaman', $pagination->nextPageUrl());
        $this->get($pagination->nextPageUrl())->assertOk()->assertSeeText('Hunian halaman 1')
            ->assertDontSeeText('Hunian halaman 10');
        $this->get(route('catalog.index', ['q' => 'Hunian halaman', 'page' => 3]))
            ->assertOk()->assertSeeText('Halaman ini kosong')->assertSee('q=Hunian%20halaman');
        $this->get(route('home'))->assertOk()->assertSee('action="'.route('catalog.index').'"', false);
    }

    public function test_location_publication_is_optional_bound_to_the_pair_and_uses_catalog_visibility(): void
    {
        $visible = $this->offer('Peta uji');
        $visible->setLocationCoordinates('-2.337060', '115.477550');
        $visible->save();
        $url = route('catalog.show', $visible);
        $map = new PublicPropertyMap;
        $this->get($url)->assertOk()->assertDontSee('data-map-preview', false);
        $this->assertSame(1, $map->get()['summary']['total']);
        $this->assertSame([], $map->get()['markers']);

        foreach ([
            ['publication_status' => PublicationStatus::Pending, 'submission_version' => 1],
            ['publication_status' => PublicationStatus::RevisionRequired, 'submission_version' => 1],
            ['availability_status' => AvailabilityStatus::Rented],
            ['publication_consent_revoked_at' => now()],
            ['whatsapp_consented_number' => '628123456700'],
            ['deleted_at' => now(), 'deleted_by' => $this->admin->id],
        ] as $index => $state) {
            $hidden = $this->offer('Lokasi privat '.$index, $state);
            $hidden->setLocationCoordinates(-2.33, 115.47);
            $hidden->recordLocationConsent('Uji');
            $hidden->save();
        }

        $visible->recordLocationConsent('Uji');
        $visible->save();
        $this->assertArrayNotHasKey('latitude', $visible->toArray());
        $this->get($url)->assertOk()
            ->assertSee('data-map-preview', false)
            ->assertSee('data-latitude="-2.33706"', false)
            ->assertSee('data-longitude="115.47755"', false)
            ->assertSee('www.google.com/maps/search/?api=1&query=-2.33706%2C115.47755', false)
            ->assertDontSee('output=embed', false);
        $data = $map->get($this->village->district->code, $this->village->code, $visible->property_category_id);
        $this->assertSame([$visible->id], array_column($data['markers'], 'id'));
        $this->assertSame(1, $data['summary']['total']);
        $this->assertSame(1, $data['summary']['mapped']);
        $this->assertSame(1, $data['summary']['by_village'][$this->village->code]);
        $this->assertSame(0, $map->get(villageCode: '63.11.00.0000')['summary']['total']);

        $visible->location_consent_at = now()->addDay();
        $visible->save();
        $this->assertSame([], $map->get()['markers']);
        $visible->recordLocationConsent('Uji');
        $visible->location_consent_revoked_at = now();
        $visible->save();
        $this->assertSame([], $map->get()['markers']);
        $this->get($url)->assertDontSee('data-map-preview', false);

        $visible->recordLocationConsent('Uji');
        $visible->location_is_demo = true;
        $visible->save();
        $this->assertSame([], $map->get()['markers']);
        $this->get($url)->assertNotFound();
        $this->app->instance('env', 'local');
        try {
            $this->get($url)->assertOk()->assertSee('data-map-preview', false)->assertSeeText('Lokasi Ilustrasi');
            $visible->location_consent_revoked_at = now();
            $visible->save();
            $this->get($url)->assertOk()->assertDontSee('data-map-preview', false);
        } finally {
            $this->app->instance('env', 'testing');
        }
        $visible->setLocationCoordinates(-2.34, 115.48);
        $visible->save();
        $this->assertNull($visible->refresh()->location_consent_at);
        $this->assertFalse($visible->location_is_demo);
        $this->assertSame([], $map->get()['markers']);
    }

    public function test_coordinates_have_server_validation_and_database_constraints(): void
    {
        $property = $this->offer('Validasi lokasi');
        foreach ([[null, 115.47], [91, 115.47], [-2.3370609, 115.47], [-2.33, 181], ['NaN', 115.47]] as [$latitude, $longitude]) {
            try {
                $property->setLocationCoordinates($latitude, $longitude);
                $this->fail('Koordinat tidak valid lolos validasi.');
            } catch (ValidationException $exception) {
                $this->assertNotEmpty($exception->errors());
            }
        }

        $property->setLocationCoordinates(-2.33, 115.47);
        $property->recordLocationConsent('Uji');
        $property->save();

        $this->expectException(QueryException::class);
        Property::whereKey($property)->update(['latitude' => -2.34]);
    }

    public function test_region_explorer_validates_filters_and_keeps_private_points_out_of_the_page(): void
    {
        $monthly = $this->offer('Rumah bulanan P06');
        $monthly->setLocationCoordinates(-2.33, 115.47);
        $monthly->recordLocationConsent('Uji');
        $monthly->save();
        $this->offer('Rumah tahunan P06', ['rental_period' => RentalPeriod::Yearly]);
        $this->offer('Privat P06', ['publication_status' => PublicationStatus::Pending, 'submission_version' => 1]);

        $response = $this->get(route('region'))->assertOk()->assertSee('Rumah bulanan P06')->assertDontSee('Privat P06');
        $this->assertStringContainsString('no-store', $response->headers->get('Cache-Control'));

        Livewire::test(PropertyExplorer::class)
            ->set('minimum', 1000)->call('apply')->assertHasErrors(['period' => 'required_with'])
            ->set('period', 'monthly')->set('maximum', 1)->call('apply')->assertHasErrors(['maximum' => 'gte'])
            ->set('maximum', 9999999)->set('district', $this->village->district->code)
            ->set('village', '63.11.01.2020')->call('apply')->assertHasErrors(['village' => 'in'])
            ->set('village', $this->village->code)->call('apply')->assertHasNoErrors()
            ->assertSee('Rumah bulanan P06')->assertDontSee('Rumah tahunan P06')->assertDispatched('p06-results')
            ->call('clearFilters')->assertSee('Rumah tahunan P06')->assertDispatched('p06-results');
    }

    private function offer(string $title, array $attributes = []): Property
    {
        $consentedAt = now()->subDay();

        return Property::forceCreate($attributes + [
            'property_owner_id' => $this->owner->id,
            'property_category_id' => PropertyCategory::where('name', 'Rumah')->sole()->id,
            'village_id' => $this->village->id,
            'title' => $title,
            'description' => 'Deskripsi pengujian katalog.',
            'address' => 'Jalan uji',
            'rental_price' => 2000000,
            'rental_period' => RentalPeriod::Monthly,
            'publication_status' => PublicationStatus::Published,
            'availability_status' => AvailabilityStatus::Available,
            'published_at' => $consentedAt,
            'publication_consent_at' => $consentedAt,
            'publication_consent_note' => 'Persetujuan uji',
            'whatsapp_consent_at' => $consentedAt,
            'whatsapp_consent_note' => 'Persetujuan uji',
            'whatsapp_consented_number' => $this->owner->whatsapp_number,
            'created_by' => $this->admin->id,
            'updated_by' => $this->admin->id,
        ]);
    }
}
