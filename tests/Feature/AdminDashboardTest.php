<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\Dashboard;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_dashboard_rejects_guest_owner_and_inactive_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
        Livewire::test(Dashboard::class)->assertForbidden();
        $inactive = User::factory()->create(['role' => UserRole::Admin, 'is_active' => false]);
        $this->actingAs($inactive)->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_lands_on_empty_dashboard_and_public_does_not_load_chart_assets(): void
    {
        $this->seed();
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSeeText('Belum ada pengajuan yang menunggu pemeriksaan.')
            ->assertSee('admin-dashboard-');
        $this->get('/')->assertOk()->assertDontSee('admin-dashboard-');

        $dashboard = Livewire::test(Dashboard::class);
        $this->assertSame(array_fill(0, 6, 0), array_values($dashboard->viewData('statistics')));
        $this->assertSame(array_fill(0, 8, 0), data_get($dashboard->viewData('charts'), 'districts.data.datasets.0.data'));
    }

    public function test_aggregates_and_inspection_use_real_status_and_visibility(): void
    {
        $this->seed();
        $this->travelTo(now()->startOfYear()->addMonth()->addDays(10));
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $owner = PropertyOwner::forceCreate(['name' => 'Pemilik uji', 'whatsapp_number' => '628123456789']);
        $base = [
            'title' => 'Penawaran uji',
            'description' => 'Deskripsi uji',
            'address' => 'Alamat uji',
            'rental_price' => 1200000,
            'rental_period' => 'monthly',
            'property_owner_id' => $owner->id,
            'property_category_id' => PropertyCategory::where('name', 'Rumah')->sole()->id,
            'village_id' => Village::firstOrFail()->id,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ];
        $published = [
            'publication_status' => 'published',
            'availability_status' => 'available',
            'published_at' => now(),
            'publication_consent_at' => now(),
            'publication_consent_note' => 'Izin uji',
            'whatsapp_consent_at' => now(),
            'whatsapp_consent_note' => 'Izin uji',
            'whatsapp_consented_number' => $owner->whatsapp_number,
        ];
        $visible = Property::forceCreate($base + $published);
        Property::forceCreate(['availability_status' => 'rented'] + $base + $published);
        Property::forceCreate(['whatsapp_consent_revoked_at' => now()] + $base + $published);
        Property::forceCreate(['deleted_at' => now(), 'deleted_by' => $admin->id] + $base + $published);
        Property::forceCreate(['created_at' => now()->startOfMonth()->subMonths(6)] + $base);
        $submitted = ['publication_status' => 'pending', 'submission_version' => 1, 'requested_availability_status' => 'available'];
        Property::forceCreate(['publication_status' => 'revision_required'] + $submitted + $base);
        Property::forceCreate(['title' => 'Pengajuan lama', 'updated_at' => now()->subDay()] + $submitted + $base);
        $pending = Property::forceCreate(['title' => 'Pengajuan baru'] + $submitted + $base);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSeeInOrder(['Pengajuan baru', 'Pengajuan lama']);
        $dashboard = Livewire::test(Dashboard::class);
        $this->assertSame([7, 2, 1, 1, 1, 1], array_values($dashboard->viewData('statistics')));
        $charts = $dashboard->viewData('charts');
        $this->assertSame([3, 2, 1, 1], data_get($charts, 'status.data.datasets.0.data'));
        $this->assertSame([0, 0, 0, 0, 0, 6], data_get($charts, 'trend.data.datasets.0.data'));
        $this->assertSame([7, 0, 0, 0], data_get($charts, 'categories.data.datasets.0.data'));
        $this->assertSame([7, 0, 0, 0, 0, 0, 0, 0], data_get($charts, 'districts.data.datasets.0.data'));
        $this->assertArrayNotHasKey('charts', $dashboard->getData());
        $this->assertArrayNotHasKey('statistics', $dashboard->getData());
        $dashboard
            ->call('inspect', $pending->id)
            ->assertReturned(['title' => $pending->title, 'owner' => $owner->name, 'address' => $pending->address, 'description' => $pending->description])
            ->call('inspect', $visible->id)->assertForbidden();
    }
}
