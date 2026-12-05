<?php

namespace Tests\Feature;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\RentalPeriod;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Database\Seeders\FacilitySeeder;
use Illuminate\Support\Facades\Storage;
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

        foreach (['price_asc' => [$cheap->id, $expensive->id], 'price_desc' => [$expensive->id, $cheap->id]] as $sort => $expected) {
            $response = $this->get(route('catalog.index', $filters + ['sort' => $sort]))->assertOk();
            $this->assertSame($expected, $response->viewData('properties')->getCollection()->modelKeys());
            $response->assertDontSeeText('Parkir')->assertDontSeeText($annual->title);
        }

        $other = District::whereKeyNot($this->village->district_id)->firstOrFail();
        $this->get(route('catalog.index', ['district' => $other->name, 'village' => $this->village->id]))->assertUnprocessable();
        $this->get(route('catalog.index', ['min_price' => 100]))->assertUnprocessable()->assertSeeText('Pilih periode');
        $this->get(route('catalog.index', ['sort' => 'price_desc']))->assertUnprocessable();
        $this->get(route('catalog.index', ['period' => 'bulan', 'min_price' => 20, 'max_price' => 10]))->assertUnprocessable();
        $this->get(route('catalog.index', ['facilities' => ['Parkir']]))->assertUnprocessable();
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
