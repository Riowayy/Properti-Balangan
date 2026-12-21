<?php

namespace Tests\Feature;

use App\Enums\AvailabilityStatus;
use App\Enums\PublicationStatus;
use App\Enums\RentalPeriod;
use App\Enums\UserRole;
use App\Models\District;
use App\Models\Facility;
use App\Models\ListingReview;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class RentalPolicyTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    private User $admin;

    private User $owner;

    private PropertyOwner $identity;

    private PropertyCategory $category;

    private Village $village;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->owner = User::factory()->create();
        $this->identity = $this->createIdentity('Pemilik uji', $this->owner);
        $this->category = PropertyCategory::create(['name' => 'Rumah']);
        $district = District::forceCreate(['code' => '63.11.01', 'name' => 'Juai']);
        $this->village = Village::forceCreate([
            'district_id' => $district->id,
            'code' => '63.11.01.2001',
            'name' => 'Desa uji',
            'type' => 'desa',
        ]);
    }

    public function test_private_routes_authorize_the_requested_property_photo_and_review_from_the_database(): void
    {
        Route::middleware(['web', 'auth:web'])->group(function (): void {
            Route::get('/policy-test/properties/{property}', fn (Property $property) => response()->noContent())
                ->can('view', 'property');
            Route::patch('/policy-test/properties/{property}', function (Property $property) {
                $property->update(['title' => 'Judul uji diperbarui']);

                return response()->noContent();
            })->can('update', 'property');
            Route::get('/policy-test/photos/{image}', fn (PropertyImage $image) => response()->noContent())
                ->can('view', 'image');
            Route::get('/policy-test/reviews/{review}', fn (ListingReview $review) => response()->noContent())
                ->can('view', 'review');
        });

        $own = $this->createProperty($this->identity);
        $otherOwner = User::factory()->create();
        $other = $this->createProperty($this->createIdentity('Pemilik lain', $otherOwner), PublicationStatus::RevisionRequired);
        $unlinked = $this->createProperty($this->createIdentity('Pemilik tanpa akun'));
        $photo = PropertyImage::forceCreate(['property_id' => $other->id, 'image_path' => 'private/fixture.webp', 'sort_order' => 1]);
        $review = $this->createReview($other);
        $ownUrl = '/policy-test/properties/'.$own->id;
        $otherUrl = '/policy-test/properties/'.$other->id;
        $unlinkedUrl = '/policy-test/properties/'.$unlinked->id;
        $photoUrl = '/policy-test/photos/'.$photo->id;
        $reviewUrl = '/policy-test/reviews/'.$review->id;

        $this->getJson($ownUrl)->assertUnauthorized();
        $this->actingAs($this->owner)->getJson($ownUrl)->assertNoContent();
        $this->patchJson($ownUrl)->assertNoContent();
        $this->getJson($otherUrl)->assertForbidden();
        $this->patchJson($otherUrl, ['property_owner_id' => $this->identity->id, 'role' => 'admin'])->assertForbidden();
        $this->assertSame('Judul uji', $other->fresh()->title);
        $this->getJson($photoUrl)->assertForbidden();
        $this->getJson($reviewUrl)->assertForbidden();
        $this->getJson($unlinkedUrl)->assertForbidden();

        $this->actingAs($otherOwner)->getJson($photoUrl)->assertNoContent();
        $this->getJson($reviewUrl)->assertNoContent();
        $this->actingAs($this->admin)->getJson($unlinkedUrl)->assertNoContent();
        $this->getJson($otherUrl)->assertNoContent();
        $this->getJson($photoUrl)->assertNoContent();
        $this->getJson($reviewUrl)->assertNoContent();

        $other->forceFill(['deleted_at' => now(), 'deleted_by' => $this->admin->id])->save();
        $this->getJson($otherUrl)->assertNotFound();
        $this->getJson($photoUrl)->assertForbidden();
        $this->getJson($reviewUrl)->assertForbidden();
        $this->assertTrue(Gate::forUser($this->admin)->denies('view', $other));
        $this->assertTrue(Gate::forUser($this->admin)->denies('forceDelete', $other));
        $this->assertTrue($this->admin->deletedProperties()->firstOrFail()->is($other));
    }

    public function test_property_permissions_depend_on_role_ownership_and_stored_status(): void
    {
        $admin = Gate::forUser($this->admin);
        $owner = Gate::forUser($this->owner);
        $unlinked = Gate::forUser(User::factory()->create());
        $inactiveAdmin = Gate::forUser(User::factory()->create(['role' => UserRole::Admin, 'is_active' => false]));
        $inactiveUser = User::factory()->create(['is_active' => false]);
        $inactiveListing = $this->createProperty($this->createIdentity('Pemilik nonaktif', $inactiveUser));

        foreach (['viewAny', 'create'] as $ability) {
            $this->assertTrue($admin->allows($ability, Property::class));
            $this->assertTrue($owner->allows($ability, Property::class));
            $this->assertTrue($unlinked->denies($ability, Property::class));
            $this->assertTrue($inactiveAdmin->denies($ability, Property::class));
        }

        $this->assertTrue(Gate::forUser($inactiveUser)->denies('view', $inactiveListing));
        $this->assertTrue(Gate::forUser($inactiveUser)->denies('submit', $inactiveListing));
        $this->assertTrue($admin->allows('view', $inactiveListing));

        foreach ([
            [PublicationStatus::Draft, true, true, false],
            [PublicationStatus::Pending, false, false, true],
            [PublicationStatus::RevisionRequired, true, true, false],
            [PublicationStatus::Published, false, true, false],
        ] as [$status, $canEdit, $canSubmit, $canReview]) {
            $property = $this->createProperty($this->identity, $status)->refresh();

            $this->assertTrue($owner->allows('view', $property));
            $this->assertSame($canEdit, $owner->allows('update', $property), $status->value);
            $this->assertSame($canSubmit, $owner->allows('submit', $property), $status->value);
            $this->assertSame($canReview, $admin->allows('review', $property), $status->value);
            $this->assertTrue($admin->allows('update', $property));
            $this->assertTrue($admin->allows('publish', $property));
            $this->assertTrue($admin->allows('delete', $property));
            $this->assertTrue($admin->denies('submit', $property));
            foreach (['review', 'publish', 'delete', 'forceDelete'] as $ability) {
                $this->assertTrue($owner->denies($ability, $property));
                $this->assertTrue($inactiveAdmin->denies($ability, $property));
            }
        }
    }

    public function test_account_identity_and_reference_data_policies_apply_to_the_stored_targets(): void
    {
        $admin = Gate::forUser($this->admin);
        $owner = Gate::forUser($this->owner);
        $other = User::factory()->create();
        $unlinked = $this->createIdentity('Pemilik belum terkait');

        $this->assertTrue($owner->allows('view', $this->identity->refresh()));
        $this->assertTrue($owner->denies('view', $unlinked));
        $this->assertTrue($owner->denies('update', $this->identity));
        $this->assertTrue($owner->denies('linkAccount', [$unlinked, $other]));
        $this->assertTrue($admin->allows('update', $unlinked));
        $this->assertTrue($admin->allows('linkAccount', [$unlinked, $other]));
        $this->assertTrue($admin->denies('linkAccount', [$unlinked, $this->admin]));
        $this->assertTrue($owner->allows('updateProfile', $this->owner));
        $this->assertTrue($owner->denies('view', $other));
        $this->assertTrue($owner->denies('updateProfile', $other));
        $this->assertTrue($owner->denies('create', User::class));
        $this->assertTrue($admin->allows('create', User::class));
        foreach (['resetPassword', 'deactivate'] as $ability) {
            $this->assertTrue($admin->allows($ability, $other));
            $this->assertTrue($admin->denies($ability, $this->admin));
            $this->assertTrue($owner->denies($ability, $other));
        }

        foreach ([$this->category, Facility::create(['name' => 'Parkir'])] as $entry) {
            $this->assertTrue($admin->allows('create', $entry::class));
            $this->assertTrue($owner->denies('create', $entry::class));
            $this->assertTrue($admin->allows('update', $entry));
            $this->assertTrue($admin->denies('delete', $entry));
            $this->assertTrue($owner->denies('update', $entry));
            $this->assertTrue($owner->denies('delete', $entry));
        }
    }

    public function test_models_follow_the_schema_relations_and_protect_workflow_fields_from_mass_assignment(): void
    {
        $property = $this->createProperty($this->identity, PublicationStatus::RevisionRequired)->refresh();
        $facility = Facility::create(['name' => 'Parkir']);
        $property->facilities()->attach($facility);
        $property->images()->save((new PropertyImage)->forceFill(['image_path' => 'private/second.webp', 'sort_order' => 2]));
        $property->images()->save((new PropertyImage)->forceFill(['image_path' => 'private/first.webp', 'sort_order' => 1]));
        $review = $this->createReview($property);

        $this->assertTrue($this->owner->propertyOwner->is($this->identity));
        $this->assertTrue($this->identity->user->is($this->owner));
        $this->assertTrue($property->owner->is($this->identity));
        $this->assertTrue($this->identity->properties->sole()->is($property));
        $this->assertTrue($property->category->is($this->category));
        $this->assertTrue($this->category->properties->sole()->is($property));
        $this->assertTrue($property->village->is($this->village));
        $this->assertTrue($this->village->properties->sole()->is($property));
        $this->assertTrue($this->village->district->villages->sole()->is($this->village));
        $this->assertTrue($property->village->is_active);
        $this->assertTrue($property->creator->is($this->admin));
        $this->assertTrue($property->updater->is($this->admin));
        $this->assertTrue($this->admin->createdProperties->sole()->is($property));
        $this->assertTrue($this->admin->updatedProperties->sole()->is($property));
        $this->assertTrue($property->facilities->sole()->is($facility));
        $this->assertTrue($facility->properties->sole()->is($property));
        $this->assertSame([1, 2], $property->images->pluck('sort_order')->all());
        $this->assertTrue($property->images->first()->property->is($property));
        $this->assertTrue($property->reviews->sole()->is($review));
        $this->assertTrue($this->admin->listingReviews->sole()->is($review));
        $this->assertTrue($review->property->is($property));
        $this->assertTrue($review->reviewer->is($this->admin));
        $this->assertNotNull($review->created_at);
        $this->assertSame('1000000', $property->rental_price);
        $this->assertSame(RentalPeriod::Monthly, $property->rental_period);
        $this->assertSame(AvailabilityStatus::Available, $property->requested_availability_status);
        $this->assertFalse($this->identity->isFillable('user_id'));
        $this->assertFalse($this->identity->isFillable('whatsapp_number'));

        $property->fill([
            'title' => 'Judul baru',
            'property_owner_id' => $this->identity->id + 1,
            'publication_status' => 'published',
            'publication_consent_at' => now(),
            'requested_availability_status' => 'rented',
            'deleted_by' => $this->admin->id,
        ]);

        $this->assertSame(['title' => 'Judul baru'], $property->getDirty());
    }

    private function createIdentity(string $name, ?User $account = null): PropertyOwner
    {
        return PropertyOwner::forceCreate([
            'name' => $name,
            'user_id' => $account?->id,
            'whatsapp_number' => '628123456789',
        ]);
    }

    private function createProperty(PropertyOwner $identity, PublicationStatus $status = PublicationStatus::Draft): Property
    {
        $attributes = match ($status) {
            PublicationStatus::Draft => [],
            PublicationStatus::Pending, PublicationStatus::RevisionRequired => [
                'submission_version' => 1,
                'requested_availability_status' => AvailabilityStatus::Available,
            ],
            PublicationStatus::Published => [
                'availability_status' => AvailabilityStatus::Available,
                'published_at' => now(),
                'publication_consent_at' => now(),
                'publication_consent_note' => 'Persetujuan uji',
                'whatsapp_consent_at' => now(),
                'whatsapp_consent_note' => 'Persetujuan kontak uji',
                'whatsapp_consented_number' => $identity->whatsapp_number,
            ],
        };

        return Property::forceCreate($attributes + [
            'property_owner_id' => $identity->id,
            'property_category_id' => $this->category->id,
            'village_id' => $this->village->id,
            'title' => 'Judul uji',
            'description' => 'Deskripsi uji',
            'address' => 'Alamat uji',
            'rental_price' => 1000000,
            'rental_period' => RentalPeriod::Monthly,
            'publication_status' => $status,
            'created_by' => $this->admin->id,
            'updated_by' => $this->admin->id,
        ]);
    }

    private function createReview(Property $property): ListingReview
    {
        return ListingReview::forceCreate([
            'property_id' => $property->id,
            'reviewed_by' => $this->admin->id,
            'review_type' => 'owner_submission',
            'decision' => 'revision_required',
            'notes' => 'Catatan revisi uji',
            'submission_version' => $property->submission_version,
        ]);
    }
}
