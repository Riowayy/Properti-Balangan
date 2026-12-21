<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\MasterData;
use App\Livewire\Admin\PropertyEditor;
use App\Livewire\PropertyExplorer;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_management_is_admin_only_and_validates_names_and_icons(): void
    {
        $this->seed();
        $this->get(route('admin.master-data.index'))->assertRedirect(route('login'));
        $owner = User::factory()->create();
        $this->actingAs($owner)->get(route('admin.master-data.index'))->assertForbidden();
        Livewire::actingAs($owner)->test(MasterData::class)->assertForbidden();
        $admin = $this->signInAdmin();
        $this->get(route('admin.master-data.index'))->assertOk()->assertSeeText('Total Kategori')->assertSeeText('Total Fasilitas');

        $page = Livewire::test(MasterData::class)->call('openEditor')
            ->set('name', ' Rumah ')->call('save')->assertHasErrors('name')
            ->set('name', 'Gudang')->set('icon', 'unsupported')->call('save')->assertHasErrors('icon')
            ->set('icon', 'o-building-office-2')->call('save')->assertHasNoErrors();
        $category = PropertyCategory::whereName('Gudang')->sole();
        $this->assertTrue($category->is_active);
        $this->assertFalse($category->supportsRooms());
        $this->assertTrue(Gate::forUser($admin)->denies('delete', $category));
        $page->call('openEditor', $category->id)->set('name', 'Gudang Usaha')->call('save')->assertHasNoErrors();
        $this->assertSame('Gudang Usaha', $category->fresh()->name);
        $page->call('requestStatus', $category->id)->call('setStatus', false)->assertSee('Data dinonaktifkan.')
            ->set('search', 'Gudang')->set('status', 'inactive')->call('applyFilters')
            ->assertViewHas('entries', fn ($entries) => $entries->total() === 1 && $entries->first()->is($category));
        $this->assertFalse($category->fresh()->is_active);
        $page->call('requestStatus', $category->id)->call('setStatus', true)->assertSee('Data diaktifkan.');
        $this->assertTrue($category->fresh()->is_active);

        $page->call('selectTab', 'facilities')->call('openEditor')->set('name', 'Panel Surya')
            ->set('icon', 'o-sun')->call('save')->assertHasNoErrors();
        $facility = Facility::whereName('Panel Surya')->sole();
        $this->assertTrue($facility->is_active);
        $page->call('requestStatus', $facility->id)->call('setStatus', false)->assertSee('Data dinonaktifkan.');
        $this->assertDatabaseHas('facilities', ['id' => $facility->id, 'is_active' => false]);
    }

    public function test_renaming_and_deactivating_master_data_preserves_existing_listings_and_ids(): void
    {
        $this->seed();
        $admin = $this->signInAdmin();
        $category = PropertyCategory::where('catalog_key', 'Rumah')->sole();
        $facility = Facility::where('catalog_key', 'Garasi')->sole();
        $owner = PropertyOwner::forceCreate(['name' => 'Pemilik Uji A06', 'whatsapp_number' => '628123456789']);
        $property = Property::forceCreate([
            'property_owner_id' => $owner->id, 'property_category_id' => $category->id,
            'village_id' => Village::where('is_active', true)->firstOrFail()->id,
            'title' => 'Properti historis A06', 'description' => 'Deskripsi', 'address' => 'Alamat',
            'rental_price' => 1000000, 'rental_period' => 'monthly', 'bedrooms' => 2,
            'publication_status' => 'published', 'availability_status' => 'available', 'published_at' => now(),
            'publication_consent_at' => now(), 'publication_consent_note' => 'Izin uji',
            'whatsapp_consent_at' => now(), 'whatsapp_consent_note' => 'Izin uji',
            'whatsapp_consented_number' => $owner->whatsapp_number, 'created_by' => $admin->id, 'updated_by' => $admin->id,
        ]);
        $property->facilities()->attach($facility);
        $page = Livewire::test(MasterData::class)->call('openEditor', $category->id)
            ->set('name', 'Hunian')->call('save')->assertHasNoErrors();
        $this->assertSame(2, $property->fresh()->roomCounts()['bedrooms']);
        $this->get(route('catalog.index', ['category' => 'Hunian']))->assertOk()->assertSeeText($property->title);

        $page->call('requestStatus', $category->id)->call('setStatus', false)
            ->call('selectTab', 'facilities')->call('requestStatus', $facility->id)->call('setStatus', false);
        $this->seed();
        $this->assertSame(4, PropertyCategory::count());
        $this->assertSame(8, Facility::count());
        $this->assertDatabaseHas('property_categories', ['id' => $category->id, 'name' => 'Hunian', 'is_active' => false]);
        $this->assertDatabaseHas('facility_property', ['facility_id' => $facility->id, 'property_id' => $property->id]);
        $this->get(route('catalog.index', ['category' => 'Hunian']))->assertUnprocessable();
        $this->get(route('catalog.index', ['facilities' => ['Garasi']]))->assertUnprocessable();
        $this->get(route('catalog.show', $property))->assertOk()->assertSeeText('Garasi')->assertSeeText('Hunian');
        $this->get(route('admin.owners.show', $owner))->assertOk()->assertSeeText($property->title);
        Livewire::test(PropertyExplorer::class)->set('category', (string) $category->id)->call('apply')->assertHasErrors('category');
        Livewire::test(PropertyEditor::class)->set('form.category', (string) $category->id)
            ->call('save', false)->assertHasErrors('form.category');
        Livewire::test(PropertyEditor::class)->set('form.facilities', [$facility->id])
            ->call('save', false)->assertHasErrors('form.facilities');
        Livewire::test(PropertyEditor::class, ['property' => (string) $property->id])
            ->assertSee('Hunian (nonaktif)')->assertSee('Fasilitas nonaktif yang tetap tercatat')
            ->call('save', false)->assertHasNoErrors();
        $this->assertSame($category->id, $property->fresh()->property_category_id);
        $this->assertSame(2, $property->fresh()->bedrooms);
        $this->assertDatabaseHas('facility_property', ['facility_id' => $facility->id, 'property_id' => $property->id]);
    }

    private function signInAdmin(): User
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin);

        return $admin;
    }
}
