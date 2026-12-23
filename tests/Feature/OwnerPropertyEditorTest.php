<?php

namespace Tests\Feature;

use App\Enums\PublicationStatus;
use App\Enums\UserRole;
use App\Livewire\Admin\PropertyEditor as AdminEditor;
use App\Livewire\Admin\ReviewDetail;
use App\Livewire\Owner\PropertyEditor;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class OwnerPropertyEditorTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_owner_drafts_submits_and_revises_through_admin_review(): void
    {
        $this->seed();
        Storage::fake('local');
        $owner = $this->owner('Pemilik editor');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($owner->user);
        $this->get(route('owner.properties.create'))->assertOk()->assertDontSeeText('Publikasikan');
        Livewire::test(PropertyEditor::class)->set('form.title', 'Draf rumah')->call('save', false)
            ->assertHasNoErrors()->assertRedirect(route('owner.properties.index'));
        $listing = Property::sole();
        $edit = route('owner.properties.edit', $listing);
        $public = route('catalog.show', $listing);
        $this->assertSame($owner->id, $listing->property_owner_id);
        $this->assertSame(PublicationStatus::Draft, $listing->publication_status);
        $this->assertNull($listing->publication_consent_at);
        $this->get($public)->assertNotFound();

        $editor = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $editor->call('save', true)->assertHasErrors('form.category')->assertSet('tab', 'general');
        $this->fillEditor($editor);
        $wrong = Village::where('district_id', '!=', $editor->get('form.district'))->firstOrFail();
        $editor->set('form.village', (string) $wrong->id)->call('save', true)
            ->assertHasErrors('form.village')->assertSet('tab', 'location');
        $editor->set('form.village', (string) Village::where('district_id', $editor->get('form.district'))->firstOrFail()->id)
            ->call('save', true)->assertHasErrors('form.publication.allowed')->assertSet('tab', 'publication')
            ->set('form.publication.allowed', true)->set('form.whatsapp.allowed', true)
            ->call('save', true)->assertHasErrors('photos')->assertSet('tab', 'photos');
        $editor->set('uploads', [UploadedFile::fake()->create('data.txt', 1, 'text/plain')])->assertHasErrors('uploads.0');
        $editor->set('uploads', [UploadedFile::fake()->image('depan.jpg'), UploadedFile::fake()->image('taman.png')])
            ->call('movePhoto', 1, -1)
            ->set('form.publication.at', '2037-01-01T00:00')
            ->set('form.publication.note', 'Catatan dari klien yang harus diabaikan')
            ->set('form.location.allowed', true)
            ->call('save', true)->assertHasNoErrors()->assertRedirect(route('owner.properties.index'));

        $photo = $listing->primaryImage()->sole();
        $privatePhoto = route('owner.properties.photo', [$listing, $photo]);
        $publicPhoto = route('catalog.photo', [$listing, $photo]);
        $listing->refresh();
        $this->assertSame(PublicationStatus::Pending, $listing->publication_status);
        $this->assertSame(1, $listing->submission_version);
        $this->assertSame('available', $listing->requested_availability_status->value);
        $this->assertNull($listing->availability_status);
        $this->assertNull($listing->publicCoordinates());
        $this->assertSame('Disetujui oleh pemilik melalui O03.', $listing->publication_consent_note);
        $this->assertSame($owner->whatsapp_number, $listing->whatsapp_consented_number);
        $this->assertFalse($listing->publication_consent_at->isFuture());
        $this->assertSame(0, $listing->reviews()->count());
        Storage::disk('local')->assertExists($photo->image_path);
        $this->get($edit)->assertForbidden();
        $this->get($privatePhoto)->assertOk();
        $this->get($publicPhoto)->assertNotFound();
        $this->get($public)->assertNotFound();

        $this->actingAs($admin);
        $this->get(route('admin.reviews.index'))->assertSeeText('Rumah editor');
        $this->decide($listing, true, 'Perjelas alamat rumah.');
        $this->assertSame(PublicationStatus::RevisionRequired, $listing->refresh()->publication_status);
        $this->get($public)->assertNotFound();

        $this->actingAs($owner->user)->get($edit)->assertOk()->assertSeeText('Perjelas alamat rumah.');
        Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id])
            ->set('form.address', 'Jalan Balangan nomor 5')->set('form.publication.allowed', true)
            ->set('form.whatsapp.allowed', true)->call('save', true)->assertHasNoErrors();
        $this->assertSame(2, $listing->refresh()->submission_version);
        $this->assertSame(1, $listing->reviews()->count());
        $this->actingAs($admin);
        $this->decide($listing);
        $this->assertSame(PublicationStatus::Published, $listing->refresh()->publication_status);
        $this->get($public)->assertOk()->assertSeeText('Jalan Balangan nomor 5');
        $this->get($publicPhoto)->assertOk();

        $this->actingAs($owner->user);
        $change = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id])
            ->set('form.title', 'Judul belum diperiksa')->set('form.availability', 'rented');
        $this->get($public)->assertOk()->assertDontSeeText('Judul belum diperiksa');
        $change->set('form.publication.allowed', true)->set('form.whatsapp.allowed', true)
            ->call('save', true)->assertHasNoErrors();
        $this->assertSame(3, $listing->refresh()->submission_version);
        $this->assertSame('available', $listing->availability_status->value);
        $this->assertSame('rented', $listing->requested_availability_status->value);
        $this->get($public)->assertNotFound();
        $this->get($publicPhoto)->assertNotFound();
        $this->get(route('catalog.contact', $listing))->assertNotFound();
        $this->actingAs($admin);
        $this->decide($listing);
        $this->assertSame('rented', $listing->refresh()->availability_status->value);
        $this->get($public)->assertNotFound();
    }

    public function test_owner_scope_and_current_status_are_enforced_on_editor_requests(): void
    {
        $this->seed();
        Storage::fake('local');
        $owner = $this->owner('Pemilik pertama');
        $other = $this->owner('Pemilik lain');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->get(route('owner.properties.create'))->assertRedirect(route('login'));
        $this->actingAs($admin)->get(route('owner.properties.create'))->assertForbidden();
        $this->actingAs(User::factory()->create())->get(route('owner.properties.create'))->assertForbidden();
        $this->actingAs($owner->user);
        Livewire::test(AdminEditor::class)->assertForbidden();
        Livewire::test(PropertyEditor::class)->set('form.owner', (string) $other->id)->assertForbidden();
        $this->assertDatabaseCount('properties', 0);

        Livewire::test(PropertyEditor::class)->call('save', false)->assertHasNoErrors();
        $listing = Property::sole();
        $this->actingAs($other->user)->get(route('owner.properties.edit', $listing))->assertNotFound();
        Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id])->assertNotFound();

        $this->actingAs($owner->user);
        $stale = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $editor = Livewire::test(PropertyEditor::class, ['property' => (string) $listing->id]);
        $this->fillEditor($editor);
        $editor->set('uploads', [UploadedFile::fake()->image('photo.jpg')])
            ->set('form.publication.allowed', true)->set('form.whatsapp.allowed', true);
        $oldNumber = $owner->whatsapp_number;
        $owner->forceFill(['whatsapp_number' => '628987654321'])->save();
        $editor->call('save', true)->assertHasErrors('form.whatsapp.allowed');
        $this->assertSame(PublicationStatus::Draft, $listing->refresh()->publication_status);
        $this->assertCount(0, $listing->images);
        $owner->forceFill(['whatsapp_number' => $oldNumber])->save();
        $editor->call('save', true)->assertHasNoErrors();
        $stale->call('removePhoto', 0)->assertForbidden();
        $this->assertSame(PublicationStatus::Pending, $listing->refresh()->publication_status);
        $this->assertCount(1, $listing->images);
    }

    private function owner(string $name): PropertyOwner
    {
        $user = User::factory()->create(['role' => UserRole::Owner]);

        return PropertyOwner::forceCreate(['user_id' => $user->id, 'name' => $name, 'whatsapp_number' => '628123456789']);
    }

    private function fillEditor($editor): void
    {
        $village = Village::where('is_active', true)->firstOrFail();
        foreach ([
            'title' => 'Rumah editor', 'category' => (string) PropertyCategory::whereName('Rumah')->sole()->id,
            'description' => 'Rumah siap ditempati.', 'price' => '2500000', 'period' => 'monthly', 'availability' => 'available',
            'district' => (string) $village->district_id, 'village' => (string) $village->id, 'address' => 'Jalan Balangan',
            'bedrooms' => '2', 'bathrooms' => '1', 'latitude' => '-2.31', 'longitude' => '115.53',
        ] as $key => $value) {
            $editor->set('form.'.$key, $value);
        }
    }

    private function decide(Property $listing, bool $revision = false, string $notes = ''): void
    {
        Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])
            ->call('confirm', $revision)->set('notes', $notes)->call('decide')->assertHasNoErrors();
    }
}
