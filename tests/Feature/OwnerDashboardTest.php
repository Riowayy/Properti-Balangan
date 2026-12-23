<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Owner\Dashboard;
use App\Livewire\Owner\PropertyIndex;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyImage;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class OwnerDashboardTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_owner_property_list_paginates_filters_and_protects_details(): void
    {
        $owner = $this->owner('Pemilik daftar');
        $other = $this->owner('Pemilik lain');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $base = ['property_owner_id' => $owner->id, 'created_by' => $admin->id, 'updated_by' => $admin->id];
        for ($i = 1; $i <= 10; $i++) {
            Property::forceCreate(['title' => "Draf daftar {$i}", 'created_at' => now()->addSeconds($i)] + $base);
        }
        $foreign = Property::forceCreate(['title' => 'Draf privat asing', 'property_owner_id' => $other->id] + $base);
        $url = route('owner.properties.index');

        $this->get($url)->assertRedirect(route('login'));
        $this->actingAs($admin)->get($url)->assertForbidden();
        Livewire::test(PropertyIndex::class)->assertForbidden();
        $this->actingAs($owner->user)->get($url)->assertOk()->assertSeeText('Properti Saya');

        $list = Livewire::test(PropertyIndex::class);
        $this->assertSame(10, $list->viewData('stats')['Total Properti']);
        $list->assertSeeText('Draf daftar 10')->assertDontSeeText('Draf privat asing')
            ->call('nextPage')->assertSeeText('Draf daftar 1')->assertDontSeeText('Draf daftar 10')
            ->set('status', 'draft')->assertSeeText('Draf daftar 10')
            ->call('selectStatus', '')->assertSet('status', '')
            ->set('search', 'tidak ditemukan')->assertSeeText('Tidak ada penawaran yang cocok.')
            ->call('selectStatus', 'draft')->assertSet('search', 'tidak ditemukan')
            ->assertSeeText('Tidak ada penawaran yang cocok.')
            ->call('resetFilters')->call('selectStatus', 'pending')->assertSeeText('Tidak ada penawaran yang cocok.')
            ->call('resetFilters')->call('selectView', 'table')->assertSet('viewMode', 'table');
        Livewire::test(PropertyIndex::class)->assertSet('viewMode', 'table')->call('inspect', $foreign->id)->assertNotFound();
        $this->actingAs($other->user)->get($url)->assertOk()->assertSeeText('Draf privat asing')->assertDontSeeText('Draf daftar 10');
    }

    public function test_linked_owner_lands_on_empty_dashboard_and_other_roles_are_denied(): void
    {
        $url = route('owner.dashboard');
        $this->get($url)->assertRedirect(route('login'));

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $unlinked = User::factory()->create();
        $inactive = $this->owner('Pemilik nonaktif', ['is_active' => false])->user;
        foreach ([$admin, $unlinked] as $account) {
            $this->actingAs($account)->get($url)->assertForbidden();
            Livewire::test(Dashboard::class)->assertForbidden();
        }
        $this->actingAs($inactive)->get($url)->assertRedirect(route('login'));

        $owner = $this->owner('Pemilik tanpa penawaran')->user;
        config(['services.admin_whatsapp_number' => 'invalid']);
        $this->post('/login', ['email' => $owner->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertOk()
            ->assertSeeText('Belum ada penawaran properti.')
            ->assertSeeText('Kontak WhatsApp admin belum tersedia.')
            ->assertDontSee('https://wa.me/')
            ->assertDontSeeText('Lihat Revisi')
            ->assertDontSee('admin-dashboard-');
        $this->get(route('admin.dashboard'))->assertForbidden();

        $dashboard = Livewire::test(Dashboard::class);
        $this->assertSame([0, 0, 0, 0], array_values($dashboard->viewData('stats')));
    }

    public function test_statistics_recent_offers_revision_notes_and_photos_are_scoped_to_the_owner(): void
    {
        $this->seed();
        Storage::fake('local');
        config(['services.admin_whatsapp_number' => '12025550101']);
        $owner = $this->owner('Pemilik pertama');
        $other = $this->owner('Pemilik kedua');
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $base = [
            'description' => 'Deskripsi uji',
            'address' => 'Alamat uji',
            'rental_price' => 650000,
            'rental_period' => 'monthly',
            'property_owner_id' => $owner->id,
            'property_category_id' => PropertyCategory::firstOrFail()->id,
            'village_id' => Village::firstOrFail()->id,
            'submission_version' => 2,
            'availability_status' => 'available',
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ];

        $oldRevision = Property::forceCreate([
            'title' => 'Revisi sebelum tiga terbaru',
            'publication_status' => 'revision_required',
            'created_at' => now()->subDay(),
        ] + $base);
        Property::forceCreate(['title' => 'Draf lama', 'created_at' => now()->subDay()] + $base);
        $revision = Property::forceCreate(['title' => 'Revisi saya', 'publication_status' => 'revision_required'] + $base);
        $pending = Property::forceCreate(['title' => 'Pengajuan saya', 'publication_status' => 'pending'] + $base);
        $published = Property::forceCreate([
            'title' => 'Properti tersewa saya',
            'publication_status' => 'published',
            'availability_status' => 'rented',
            'published_at' => now(),
            'publication_consent_at' => now(),
            'publication_consent_note' => 'Izin uji',
            'whatsapp_consent_at' => now(),
            'whatsapp_consent_note' => 'Izin uji',
            'whatsapp_consented_number' => $owner->whatsapp_number,
        ] + $base);
        $foreign = Property::forceCreate([
            'title' => 'Revisi milik akun lain',
            'publication_status' => 'revision_required',
            'property_owner_id' => $other->id,
            'created_by' => $owner->user_id,
        ] + $base);
        $deleted = Property::forceCreate(['title' => 'Penawaran dihapus', 'deleted_at' => now(), 'deleted_by' => $admin->id] + $base);

        foreach ([[$revision, 1, 'Catatan lama'], [$revision, 2, 'Catatan saya'], [$foreign, 2, 'Catatan privat akun lain']] as [$property, $version, $notes]) {
            $property->reviews()->forceCreate([
                'reviewed_by' => $admin->id,
                'review_type' => 'owner_submission',
                'decision' => 'revision_required',
                'submission_version' => $version,
                'notes' => $notes,
            ]);
        }

        $photo = PropertyImage::forceCreate(['property_id' => $revision->id, 'image_path' => 'uji.webp', 'sort_order' => 1]);
        Storage::disk('local')->put($photo->image_path, file_get_contents(public_path('images/beranda/rumah-modern.webp')));
        $photoUrl = route('owner.properties.photo', [$revision, $photo]);

        $page = $this->actingAs($owner->user)->get(route('owner.dashboard'))->assertOk()
            ->assertSeeInOrder(['Properti tersewa saya', 'Pengajuan saya', 'Revisi saya'])
            ->assertSeeInOrder(['Properti tersewa saya', 'Dipublikasikan', 'Tersewa', 'Pengajuan saya', 'Menunggu Pemeriksaan', 'Revisi saya', 'Perlu Revisi'])
            ->assertDontSee('<x-badge', false)
            ->assertSeeText('2 penawaran memerlukan revisi')
            ->assertSee($photoUrl)
            ->assertSee('https://wa.me/12025550101?text=')
            ->assertDontSeeText($oldRevision->title)
            ->assertDontSeeText($foreign->title)
            ->assertDontSeeText($deleted->title);
        $this->assertStringContainsString('no-store', $page->headers->get('Cache-Control'));
        $this->get($photoUrl)->assertOk()->assertHeader('Content-Type', 'image/webp');
        $this->get(route('owner.properties.photo', [$pending, $photo]))->assertNotFound();
        $this->get(route('admin.properties.photo', [$revision, $photo]))->assertForbidden();
        $this->get(route('catalog.photo', [$revision, $photo]))->assertNotFound();
        $this->get(route('catalog.show', $published))->assertNotFound();

        $dashboard = Livewire::test(Dashboard::class);
        $this->assertSame([5, 1, 1, 2], array_values($dashboard->viewData('stats')));
        $this->assertSame([$published->id, $pending->id, $revision->id], $dashboard->viewData('recent')->modelKeys());
        $dashboard->set('revisionsOpen', true)->assertSeeText($oldRevision->title)->assertDontSeeText($foreign->title)
            ->call('inspect', $revision->id)->assertSet('detailOpen', true)->assertSet('revisionsOpen', false)
            ->assertSeeText('Catatan saya')->assertDontSeeText('Catatan lama');
        Livewire::test(Dashboard::class)->call('inspect', $foreign->id)->assertNotFound();
        Livewire::test(Dashboard::class)->call('inspect', $deleted->id)->assertNotFound();

        $this->actingAs($other->user)->get($photoUrl)->assertForbidden();
        $otherDashboard = Livewire::test(Dashboard::class)->call('inspect', $foreign->id);
        $this->assertSame([1, 0, 0, 1], array_values($otherDashboard->viewData('stats')));
        $otherDashboard->assertSeeText('Catatan privat akun lain')->assertDontSeeText('Catatan saya');
    }

    private function owner(string $name, array $attributes = []): PropertyOwner
    {
        $user = User::factory()->create($attributes);

        return PropertyOwner::forceCreate(['user_id' => $user->id, 'name' => $name, 'whatsapp_number' => '628123456789']);
    }
}
