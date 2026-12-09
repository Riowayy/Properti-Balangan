<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\PropertyIndex;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminPropertyIndexTest extends TestCase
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
        $this->owner = PropertyOwner::forceCreate(['name' => 'Pemilik Indah', 'whatsapp_number' => '628123456789']);
        $this->village = Village::firstOrFail();
    }

    public function test_only_active_admins_can_access_the_list_actions_and_private_photos(): void
    {
        $property = $this->offer('Draf privat A02');
        $image = $property->images()->forceCreate(['image_path' => 'private.webp', 'sort_order' => 1]);

        $this->get(route('admin.properties.index'))->assertRedirect(route('login'));
        $this->get(route('admin.properties.photo', [$property, $image]))->assertRedirect(route('login'));

        $ownerAccount = User::factory()->create();
        $this->owner->forceFill(['user_id' => $ownerAccount->id])->save();
        $this->actingAs($ownerAccount)->get(route('admin.properties.index'))->assertForbidden();
        $this->get(route('admin.properties.photo', [$property, $image]))->assertForbidden();
        Livewire::test(PropertyIndex::class)->assertForbidden();

        $inactive = User::factory()->create(['role' => UserRole::Admin, 'is_active' => false]);
        $this->actingAs($inactive)->get(route('admin.properties.index'))->assertRedirect(route('login'));
    }

    public function test_filters_tabs_sorting_and_pagination_use_server_data(): void
    {
        foreach (range(1, 11) as $number) {
            $this->offer(sprintf('Draf properti %02d', $number), ['created_at' => now()->subDays(12 - $number)]);
        }
        $pending = $this->offer('Pengajuan uji', [
            'publication_status' => 'pending',
            'submission_version' => 1,
            'requested_availability_status' => 'available',
            'availability_status' => 'rented',
            'property_category_id' => PropertyCategory::where('name', 'Kos')->sole()->id,
        ]);

        $this->actingAs($this->admin)->get(route('admin.properties.index'))->assertOk()
            ->assertSeeText('Kelola Penawaran')->assertSeeText('12 hasil')->assertDontSee('admin-dashboard-');

        Livewire::test(PropertyIndex::class)
            ->assertSeeInOrder(['Pengajuan uji', 'Draf properti 11'])
            ->assertDontSee('Draf properti 01')
            ->call('nextPage')->assertSee('Draf properti 01')->assertDontSee('Pengajuan uji')
            ->set('filters.search', $this->owner->name)
            ->set('filters.category', $pending->property_category_id)
            ->set('filters.district', $this->village->district_id)
            ->set('filters.availability', 'rented')
            ->call('applyFilters')->assertSee('1 hasil')->assertSee('Pengajuan uji')->assertDontSee('Draf properti 01')
            ->call('selectStatus', 'draft')->assertSeeText('Tidak ada penawaran pada daftar ini.')
            ->call('resetFilters')->assertSee('12 hasil')
            ->set('filters.sort', 'oldest')->call('applyFilters')
            ->assertSeeInOrder(['Draf properti 01', 'Draf properti 02'])
            ->set('filters.search', 'properti 11')->call('applyFilters')->assertSee('1 hasil')
            ->set('filters.category', 999999)->call('applyFilters')->assertHasErrors('filters.category');
    }

    public function test_soft_delete_records_admin_and_immediately_withdraws_public_access(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('photo.webp', file_get_contents(public_path('images/beranda/rumah-modern.webp')));
        $property = $this->offer('Rumah tampil untuk uji A02', [
            'publication_status' => 'published',
            'availability_status' => 'available',
            'published_at' => now(),
            'publication_consent_at' => now(),
            'publication_consent_note' => 'Izin uji',
            'whatsapp_consent_at' => now(),
            'whatsapp_consent_note' => 'Izin uji',
            'whatsapp_consented_number' => $this->owner->whatsapp_number,
        ]);
        $image = $property->images()->forceCreate(['image_path' => 'photo.webp', 'sort_order' => 1]);
        $other = $this->offer('Draf lain');
        $this->get(route('catalog.show', $property))->assertOk();
        $this->get(route('catalog.photo', [$property, $image]))->assertOk();
        $this->get(route('catalog.contact', $property))->assertRedirect();

        $this->actingAs($this->admin);
        $this->get(route('admin.properties.photo', [$property, $image]))->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get(route('admin.properties.photo', [$other, $image]))->assertNotFound();

        Livewire::test(PropertyIndex::class)
            ->call('inspect', $property->id)->assertSet('detailOpen', true)->assertSeeText('Visibilitas Publik')
            ->call('requestDelete', $property->id)->assertSet('deleteOpen', true)
            ->call('deleteProperty')->assertSet('detailOpen', false)->assertSet('deleteOpen', false)
            ->assertSeeText('Penawaran dihapus dari daftar.');
        $this->assertSoftDeleted($property);
        $this->assertDatabaseHas('properties', ['id' => $property->id, 'deleted_by' => $this->admin->id, 'publication_status' => 'published']);
        $this->assertModelExists($image);
        Storage::disk('local')->assertExists('photo.webp');

        $this->get(route('catalog.show', $property))->assertNotFound();
        $this->get(route('catalog.photo', [$property, $image]))->assertNotFound();
        $this->get(route('catalog.contact', $property))->assertNotFound();
        $this->get(route('admin.properties.photo', [$property, $image]))->assertNotFound();
        $this->get(route('catalog.index'))->assertDontSeeText($property->title);
        $this->get(route('home'))->assertDontSeeText($property->title);
        $this->get(route('region'))->assertDontSeeText($property->title);
    }

    private function offer(string $title, array $attributes = []): Property
    {
        return Property::forceCreate($attributes + [
            'title' => $title,
            'description' => 'Deskripsi uji',
            'address' => 'Alamat uji',
            'rental_price' => 1200000,
            'rental_period' => 'monthly',
            'property_owner_id' => $this->owner->id,
            'property_category_id' => PropertyCategory::where('name', 'Rumah')->sole()->id,
            'village_id' => $this->village->id,
            'created_by' => $this->admin->id,
            'updated_by' => $this->admin->id,
        ]);
    }
}
