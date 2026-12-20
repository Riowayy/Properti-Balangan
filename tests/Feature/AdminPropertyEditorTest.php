<?php

namespace Tests\Feature;

use App\Enums\PublicationStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\PropertyEditor;
use App\Livewire\Admin\ReviewDetail;
use App\Models\Facility;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminPropertyEditorTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_incomplete_draft_is_visible_only_to_admin_and_can_be_completed_in_shared_editor(): void
    {
        $owner = $this->signInAdmin();
        Storage::fake('local');
        $this->get(route('admin.properties.create'))->assertOk()->assertSeeText('Tambah Penawaran');
        Livewire::test(PropertyEditor::class)->call('save', false)->assertRedirect(route('admin.properties.index'));
        $draft = Property::sole();
        $this->assertNull($draft->property_owner_id);
        $this->assertNull($draft->rental_price);
        $this->get(route('catalog.show', $draft))->assertNotFound();
        $this->get(route('admin.properties.index'))->assertOk()->assertSeeText('Draft tanpa judul');
        $this->get(route('admin.properties.edit', $draft))->assertOk()->assertSeeText('Edit Penawaran');

        Livewire::test(PropertyEditor::class, ['property' => (string) $draft->id])
            ->call('cancel')->assertRedirect(route('admin.properties.index'));
        $editor = Livewire::test(PropertyEditor::class, ['property' => (string) $draft->id]);
        $this->fillEditor($editor, $owner);
        $editor->call('cancel')->assertSet('cancelOpen', true)->set('cancelOpen', false)
            ->set('uploads', [UploadedFile::fake()->image('jalan.png'), UploadedFile::fake()->image('depan.jpg')])
            ->call('movePhoto', 1, -1)->call('save', true)->assertHasNoErrors()
            ->assertRedirect(route('admin.properties.index'));

        $draft->refresh();
        $this->assertSame(PublicationStatus::Published, $draft->publication_status);
        $this->assertSame(0, $draft->submission_version);
        $this->assertSame(0, $draft->bedrooms);
        $this->assertSame('2026-12-01 02:00:00', $draft->publication_consent_at->format('Y-m-d H:i:s'));
        $this->assertSame($owner->whatsapp_number, $draft->whatsapp_consented_number);
        $this->assertSame(['latitude' => -2.31, 'longitude' => 115.53], $draft->publicCoordinates());
        $this->assertSame('admin_direct', $draft->reviews()->sole()->review_type);
        $this->assertCount(2, $draft->facilities);
        $old = $draft->images;
        $this->assertCount(2, $old);
        $this->assertStringEndsWith('.webp', $old->first()->image_path);
        Storage::disk('local')->assertExists($old->pluck('image_path')->all());
        $this->get(route('catalog.show', $draft))->assertOk();
        $this->get(route('catalog.photo', [$draft, $old->first()]))->assertOk();

        $legacyFacility = Facility::create(['name' => 'Fasilitas historis']);
        $draft->facilities()->attach($legacyFacility);
        Livewire::test(PropertyEditor::class, ['property' => (string) $draft->id])
            ->call('movePhoto', 1, -1)->call('removePhoto', 1)
            ->set('form.availability', 'rented')->call('save', true)->assertHasNoErrors()
            ->assertRedirect(route('admin.properties.index'));
        $this->assertSame($old[1]->id, $draft->primaryImage()->firstOrFail()->id);
        $this->assertTrue($draft->facilities()->whereKey($legacyFacility->id)->exists());
        Storage::disk('local')->assertMissing($old[0]->image_path);
        Storage::disk('local')->assertExists($old[1]->image_path);
        $this->get(route('catalog.show', $draft))->assertNotFound();
        $this->get(route('catalog.photo', [$draft, $old[1]]))->assertNotFound();

        Livewire::test(PropertyEditor::class, ['property' => (string) $draft->id])
            ->set('form.owner', '')->set('form.category', '')->set('form.bedrooms', '')->set('form.bathrooms', '')
            ->set('form.district', '')->call('save', false)->assertHasNoErrors();
        $this->get(route('admin.reviews.history'))->assertOk()->assertSeeText($draft->title);
        $this->get(route('admin.reviews.record', $draft->reviews()->firstOrFail()))->assertOk()
            ->assertDontSeeText('Setujui Penawaran');
    }

    public function test_validation_routes_to_tabs_and_never_persists_partial_publication(): void
    {
        $owner = $this->signInAdmin();
        Storage::fake('local');
        $editor = Livewire::test(PropertyEditor::class)->call('save', true)
            ->assertHasErrors('form.title')->assertSet('tab', 'general');
        $this->fillEditor($editor, $owner);
        $wrongVillage = Village::where('district_id', '!=', $editor->get('form.district'))->firstOrFail();
        $editor->set('form.village', (string) $wrongVillage->id)->call('save', true)
            ->assertHasErrors('form.village')->assertSet('tab', 'location');
        $editor->set('form.village', (string) Village::where('district_id', $editor->get('form.district'))->firstOrFail()->id)
            ->set('form.longitude', '181')->call('save', true)
            ->assertHasErrors('form.longitude')->assertSet('tab', 'location');
        $editor->set('form.longitude', '115.53')
            ->set('form.category', (string) PropertyCategory::whereName('Tanah')->sole()->id)
            ->assertSet('form.bedrooms', '')->set('form.bathrooms', '1')->call('save', true)
            ->assertHasErrors('form.bathrooms')->assertSet('tab', 'features');
        $editor->set('form.bathrooms', '')->set('form.whatsapp.allowed', false)->call('save', true)
            ->assertHasErrors('form.whatsapp.allowed')->assertSet('tab', 'publication');
        $editor->set('form.whatsapp.allowed', true)->set('form.whatsapp.at', '2037-01-01T00:00')->call('save', true)
            ->assertHasErrors('form.whatsapp.at')->assertSet('tab', 'publication');
        $editor->set('form.whatsapp.at', '2026-12-01T10:00')->call('save', true)
            ->assertHasErrors('photos')->assertSet('tab', 'photos');
        $editor->set('uploads', [UploadedFile::fake()->create('not-image.txt', 5, 'text/plain')])
            ->assertHasErrors('uploads.0');
        $editor->set('uploads', [UploadedFile::fake()->image('large.jpg')->size(2049)])
            ->assertHasErrors('uploads.0');
        $editor->set('uploads', array_map(fn ($i) => UploadedFile::fake()->image("$i.jpg"), range(1, 6)))
            ->assertHasErrors('uploads')->assertSet('photos', []);
        $this->assertDatabaseCount('properties', 0);
        $this->assertSame([], Storage::disk('local')->allFiles('properties'));
    }

    public function test_pending_direct_publication_preserves_versions_and_rejects_stale_editor_and_review(): void
    {
        $owner = $this->signInAdmin();
        Storage::fake('local');
        $editor = Livewire::test(PropertyEditor::class);
        $this->fillEditor($editor, $owner);
        $editor->set('uploads', [UploadedFile::fake()->image('rumah.jpg')])->call('save', false)->assertHasNoErrors();
        $listing = Property::sole();
        $listing->forceFill(['publication_status' => 'pending', 'submission_version' => 2])->save();
        $listing->reviews()->forceCreate([
            'reviewed_by' => auth()->id(), 'review_type' => 'owner_submission', 'submission_version' => 1,
            'decision' => 'revision_required', 'notes' => 'Alamat sebelumnya kurang jelas.',
        ]);
        $review = Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])->call('confirm', false);
        $stale = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $current = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $current->call('save', false)->assertHasErrors('editor');
        $current->set('form.title', 'Rumah setelah diperiksa')->call('save', true)->assertHasNoErrors();
        $stale->call('save', true)->assertHasErrors('editor');
        $review->call('decide')->assertHasErrors('decision');
        $this->assertSame(2, $listing->refresh()->submission_version);
        $this->assertDatabaseCount('listing_reviews', 2);
        $this->assertNotNull($listing->reviews()->where('submission_version', 1)->first());
        $this->assertNull($listing->reviews()->where('review_type', 'admin_direct')->firstOrFail()->submission_version);
        $this->get(route('admin.reviews.history'))->assertOk()->assertSeeText('Rumah setelah diperiksa');
        $this->get(route('catalog.show', $listing))->assertOk();

        $editor = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $editor->set('form.latitude', '-2.32')->call('save', true)->assertHasErrors('form.location.at');
        $editor->set('form.location.allowed', false)->call('save', true)->assertHasNoErrors();
        $this->assertNull($listing->refresh()->publicCoordinates());
        $owner->forceFill(['whatsapp_number' => '628321234567'])->save();
        $this->get(route('catalog.show', $listing))->assertNotFound();
        Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id])
            ->assertSet('form.whatsapp.allowed', false)->call('save', true)->assertHasErrors('form.whatsapp.allowed');
    }

    public function test_property_owner_can_be_created_without_account_and_non_admin_is_denied(): void
    {
        $this->get(route('admin.properties.create'))->assertRedirect(route('login'));
        $this->signInAdmin();
        Livewire::test(PropertyEditor::class)
            ->set('newOwner.name', 'Pemilik Baru')->set('newOwner.whatsapp_number', '+62 123')
            ->call('addOwner')->assertHasErrors('whatsapp_number')
            ->set('newOwner.whatsapp_number', '628123450009')->call('addOwner')->assertHasNoErrors();
        $created = PropertyOwner::whereName('Pemilik Baru')->sole();
        $this->assertNull($created->user_id);
        Livewire::test(PropertyEditor::class)->call('save', false);
        $draft = Property::sole();
        $this->actingAs(User::factory()->create(['role' => UserRole::Owner]));
        $this->get(route('admin.properties.create'))->assertForbidden();
        $this->get(route('admin.properties.edit', $draft))->assertForbidden();
        Livewire::test(PropertyEditor::class)->assertForbidden();
    }

    public function test_failed_photo_replacement_rolls_back_metadata_and_cleans_new_files(): void
    {
        $owner = $this->signInAdmin();
        Storage::fake('local');
        $editor = Livewire::test(PropertyEditor::class);
        $this->fillEditor($editor, $owner);
        $editor->set('uploads', [UploadedFile::fake()->image('lama.jpg')])->call('save', false)->assertHasNoErrors();
        $listing = Property::sole();
        $old = $listing->primaryImage()->sole();

        Event::listen('eloquent.creating: '.PropertyImage::class, function (): never {
            throw new \RuntimeException('Simulasi gagal menyimpan metadata foto.');
        });

        Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id])
            ->set('form.title', 'Perubahan gagal')->call('removePhoto', 0)
            ->set('uploads', [UploadedFile::fake()->image('baru.jpg')])
            ->call('save', false)->assertHasErrors('editor');

        $this->assertSame('Rumah Uji Balangan', $listing->refresh()->title);
        $this->assertSame($old->id, $listing->primaryImage()->sole()->id);
        $this->assertSame([$old->image_path], Storage::disk('local')->allFiles('properties'));
    }

    private function signInAdmin(): PropertyOwner
    {
        $this->travelTo(Carbon::parse('2026-12-21 00:00:00', 'UTC'));
        $this->seed();
        $this->actingAs(User::factory()->create(['role' => UserRole::Admin]));

        return PropertyOwner::forceCreate(['name' => 'Pemilik Uji', 'whatsapp_number' => '628123456789']);
    }

    private function fillEditor($editor, PropertyOwner $owner): void
    {
        $village = Village::where('is_active', true)->firstOrFail();
        $values = [
            'owner' => (string) $owner->id, 'title' => 'Rumah Uji Balangan',
            'category' => (string) PropertyCategory::whereName('Rumah')->sole()->id,
            'description' => 'Rumah siap ditempati.', 'price' => '2500000', 'period' => 'monthly',
            'availability' => 'available', 'district' => (string) $village->district_id, 'village' => (string) $village->id,
            'address' => 'Alamat Properti Uji', 'bedrooms' => '0', 'bathrooms' => '1',
            'facilities' => Facility::whereIn('name', ['Garasi', 'Wi-Fi'])->pluck('id')->all(),
            'latitude' => '-2.31', 'longitude' => '115.53',
        ];
        foreach ($values as $key => $value) {
            $editor->set('form.'.$key, $value);
        }
        foreach (['publication', 'whatsapp', 'location'] as $kind) {
            $editor->set('form.'.$kind, ['allowed' => true, 'at' => '2026-12-01T10:00', 'note' => 'Persetujuan tertulis pemilik uji.']);
        }
    }
}
