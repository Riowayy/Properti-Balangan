<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\ReviewDetail;
use App\Livewire\Admin\ReviewIndex;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminReviewTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_approval_requires_consent_and_media_and_applies_the_reviewed_version_once(): void
    {
        $listing = $this->pending();
        $url = route('admin.reviews.show', $listing);
        $this->get($url)->assertOk()->assertSeeText('Kelengkapan Data');
        $this->get(route('catalog.show', $listing))->assertNotFound();
        $component = Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])->call('confirm', false);
        $component->call('decide')->assertHasErrors('decision');
        $this->assertDatabaseCount('listing_reviews', 0);

        $listing->forceFill([
            'publication_consent_at' => now(), 'publication_consent_note' => 'Izin tertulis',
            'whatsapp_consent_at' => now(), 'whatsapp_consent_note' => 'Izin tertulis',
            'whatsapp_consented_number' => $listing->owner->whatsapp_number,
        ])->save();
        Storage::fake('local')->put('review.webp', file_get_contents(public_path('images/beranda/rumah-modern.webp')));
        $listing->images()->forceCreate(['sort_order' => 1, 'image_path' => 'review.webp']);

        $second = Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])->call('confirm', false);
        $component->call('decide')->assertRedirect(route('admin.reviews.history'));
        $second->call('decide')->assertHasErrors('decision');
        $this->assertDatabaseCount('listing_reviews', 1);
        $this->assertDatabaseHas('listing_reviews', ['property_id' => $listing->id, 'submission_version' => 1, 'decision' => 'approved']);
        $this->assertDatabaseHas('properties', ['id' => $listing->id, 'availability_status' => 'available', 'requested_availability_status' => null]);
        $this->get(route('catalog.show', $listing))->assertOk();
        $this->get(route('admin.reviews.record', $listing->reviews()->sole()))->assertOk()->assertDontSeeText('Setujui Penawaran');
    }

    public function test_review_search_treats_wildcards_literally_and_keeps_the_queue_total(): void
    {
        $listing = $this->pending();

        Livewire::test(ReviewIndex::class)
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 1)
            ->set('search', '%')->call('applyFilters')
            ->assertViewHas('rows', fn ($rows) => $rows->total() === 0)
            ->assertViewHas('pendingCount', 1)
            ->set('search', 'Pemilik')->call('applyFilters')
            ->assertViewHas('rows', fn ($rows) => $rows->sole()->is($listing));
    }

    public function test_revision_rejects_stale_versions_and_missing_reasons(): void
    {
        $listing = $this->pending();
        $stale = Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])->call('confirm', true);
        $listing->forceFill(['submission_version' => 2])->save();
        $stale->set('notes', 'Alamat perlu koreksi')->call('decide')->assertHasErrors('decision');

        Livewire::test(ReviewIndex::class)->call('preview', $listing->id)->assertSet('previewOpen', true)
            ->assertSeeText('Buka Pemeriksaan');
        Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])
            ->call('confirm', true)->set('notes', '  ')->call('decide')->assertHasErrors('notes')
            ->set('notes', 'Alamat perlu koreksi')->call('decide')->assertRedirect(route('admin.reviews.history'));
        $this->assertDatabaseHas('listing_reviews', ['property_id' => $listing->id, 'submission_version' => 2, 'decision' => 'revision_required']);
        $this->assertDatabaseHas('properties', ['id' => $listing->id, 'publication_status' => 'revision_required', 'availability_status' => 'rented']);
        $this->get(route('catalog.show', $listing))->assertNotFound();

        $this->actingAs(User::factory()->create());
        $this->get(route('admin.reviews.index'))->assertForbidden();
        $this->get(route('admin.reviews.show', $listing))->assertForbidden();
        Livewire::test(ReviewIndex::class)->assertForbidden();
    }

    public function test_review_checks_room_counts_using_the_category_key(): void
    {
        $listing = $this->pending();
        $listing->category->forceFill(['name' => 'Hunian'])->save();
        $listing->forceFill(['bedrooms' => 2])->save();

        Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])
            ->assertViewHas('checks', fn (array $checks) => $checks['Informasi properti']);

        $land = PropertyCategory::where('catalog_key', 'Tanah')->sole();
        $land->forceFill(['name' => 'Lahan'])->save();
        $listing->forceFill(['property_category_id' => $land->id])->save();

        Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])
            ->assertViewHas('checks', fn (array $checks) => ! $checks['Informasi properti']);

        $listing->forceFill(['bedrooms' => null])->save();
        Livewire::test(ReviewDetail::class, ['property' => (string) $listing->id])
            ->assertViewHas('checks', fn (array $checks) => $checks['Informasi properti']);
    }

    private function pending(): Property
    {
        $this->seed();
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin);
        $owner = PropertyOwner::forceCreate(['name' => 'Pemilik pengajuan', 'whatsapp_number' => '628123456789']);

        return Property::forceCreate([
            'title' => 'Pengajuan uji', 'description' => 'Deskripsi lengkap', 'address' => 'Alamat lengkap',
            'property_owner_id' => $owner->id, 'property_category_id' => PropertyCategory::firstOrFail()->id,
            'village_id' => Village::where('is_active', true)->firstOrFail()->id,
            'created_by' => $admin->id, 'updated_by' => $admin->id,
            'rental_price' => 2000000, 'rental_period' => 'monthly', 'publication_status' => 'pending',
            'submission_version' => 1, 'availability_status' => 'rented', 'requested_availability_status' => 'available',
        ]);
    }
}
