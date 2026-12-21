<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Livewire\Admin\OwnerDetail;
use App\Livewire\Admin\OwnerIndex;
use App\Mail\OwnerPasswordLink;
use App\Models\Property;
use App\Models\PropertyCategory;
use App\Models\PropertyOwner;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AdminOwnerManagementTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_admin_can_filter_and_add_unlinked_or_linked_owners(): void
    {
        Mail::fake();
        $this->get(route('admin.owners.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('admin.owners.index'))->assertForbidden();
        $admin = $this->signInAdmin();
        $page = Livewire::test(OwnerIndex::class)
            ->call('startAdding')->set('name', 'Ratna')->set('whatsapp_number', '628123444567')
            ->set('email', 'contact@example.test')->call('saveOwner')->assertHasNoErrors();
        $owner = PropertyOwner::sole();
        $this->assertNull($owner->user_id);
        $this->assertSame('contact@example.test', $owner->email);
        Mail::assertNothingSent();

        $page->call('startAdding')->set('name', 'Farid')->set('whatsapp_number', '628111222333')
            ->set('createAccount', true)->call('saveOwner')->assertHasErrors('email')
            ->set('email', $admin->email)->call('saveOwner')->assertHasErrors('email')
            ->set('email', 'FARID@example.test')->call('saveOwner')->assertHasNoErrors();
        $this->assertDatabaseCount('property_owners', 2);
        $account = PropertyOwner::whereName('Farid')->sole()->user;
        $this->assertSame('farid@example.test', $account->email);
        $this->assertSame(UserRole::Owner, $account->role);
        Mail::assertSent(OwnerPasswordLink::class, fn ($mail) => $mail->hasTo($account->email));

        $this->get(route('admin.owners.index'))->assertOk()->assertSeeText('Akun Nonaktif')->assertSeeText('Tanpa Akun');
        $page->assertViewHas('owners', fn ($owners) => $owners->total() === 2)
            ->set('status', 'unlinked')->set('search', 'contact@')->call('applyFilters')
            ->assertViewHas('owners', fn ($owners) => $owners->total() === 1)
            ->assertViewHas('stats', ['Total Pemilik' => 2, 'Akun Aktif' => 1, 'Akun Nonaktif' => 0])
            ->assertSee('Ratna')->assertDontSee('Farid');
    }

    public function test_existing_owner_receives_expiring_single_use_link_and_can_reset_again(): void
    {
        Mail::fake();
        $this->signInAdmin();
        $owner = $this->owner();
        $detail = Livewire::test(OwnerDetail::class, ['owner' => $owner])
            ->call('selectTab', 'account')->call('startCreatingAccount')
            ->set('email', 'owner@example.test')->call('createAccount')->assertHasNoErrors();
        $account = $owner->fresh()->user;
        $mail = Mail::sent(OwnerPasswordLink::class)->sole();
        $mail->assertSeeInHtml('Atur Kata Sandi');
        $url = $mail->content()->with['url'];
        $token = basename(parse_url($url, PHP_URL_PATH));
        $this->assertTrue(Password::broker()->tokenExists($account, $token));
        $detail->call('sendPasswordLink', false)->assertSee('Tunggu satu menit');
        $this->travel(61)->minutes();
        $this->assertFalse(Password::broker()->tokenExists($account, $token));
        $detail->call('sendPasswordLink', true)->assertSee('telah dikirim');
        $mail = Mail::sent(OwnerPasswordLink::class)->last();
        $url = $mail->content()->with['url'];
        $token = basename(parse_url($url, PHP_URL_PATH));

        Auth::logout();
        $this->get($url)->assertOk()->assertHeader('Referrer-Policy', 'no-referrer');
        $this->from($url)->post(route('owner.password.update'), [
            'token' => $token, 'email' => $account->email,
            'password' => 'baru12', 'password_confirmation' => 'salah1',
        ])->assertSessionHasErrors('password');
        $payload = [
            'token' => $token, 'email' => $account->email,
            'password' => 'baru12', 'password_confirmation' => 'baru12',
        ];
        $this->post(route('owner.password.update'), $payload)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check('baru12', $account->fresh()->password));
        $this->post(route('owner.password.update'), $payload)->assertSessionHasErrors('email');
    }

    public function test_mail_failure_preserves_account_and_allows_resend(): void
    {
        $fake = Mail::fake();
        $this->signInAdmin();
        $owner = $this->owner();
        Mail::shouldReceive('to')->once()->andThrow(new TransportException('SMTP uji tidak tersedia'));
        $detail = Livewire::test(OwnerDetail::class, ['owner' => $owner])
            ->set('email', 'resend@example.test')->call('createAccount')
            ->assertHasNoErrors()->assertSee('Email gagal dikirim');
        $this->assertNotNull($owner->fresh()->user_id);
        $this->travel(61)->seconds();
        Mail::swap($fake);
        $detail->call('sendPasswordLink', false)->assertSee('telah dikirim');
        Mail::assertSent(OwnerPasswordLink::class);
    }

    public function test_revocation_of_session_and_contact_does_not_change_publication_status(): void
    {
        $admin = $this->signInAdmin();
        $account = User::factory()->create();
        $owner = $this->owner($account);
        $this->seed();
        $property = Property::forceCreate([
            'property_owner_id' => $owner->id, 'property_category_id' => PropertyCategory::firstOrFail()->id,
            'village_id' => Village::firstOrFail()->id, 'title' => 'Rumah A05', 'description' => 'Deskripsi',
            'address' => 'Alamat', 'rental_price' => 1000000, 'rental_period' => 'monthly',
            'publication_status' => 'published', 'availability_status' => 'available', 'published_at' => now(),
            'publication_consent_at' => now(), 'publication_consent_note' => 'Persetujuan uji',
            'whatsapp_consent_at' => now(), 'whatsapp_consent_note' => 'Persetujuan kontak uji',
            'whatsapp_consented_number' => $owner->whatsapp_number, 'created_by' => $admin->id, 'updated_by' => $admin->id,
        ]);
        $this->get(route('catalog.show', $property))->assertOk();

        $detail = Livewire::test(OwnerDetail::class, ['owner' => $owner])
            ->call('setAccountActive', false)->assertSee('Akun dinonaktifkan');
        $this->assertFalse($account->fresh()->is_active);
        $this->get(route('catalog.show', $property))->assertOk();
        $detail->call('setAccountActive', true)->assertSee('Akun diaktifkan');
        $this->actingAs($account->fresh())->withSession(['owner_session_version' => 0])
            ->get(route('admin.owners.index'))->assertRedirect(route('login'));
        $this->assertGuest();
        $this->actingAs($account->fresh())->withSession(['owner_session_version' => 1])
            ->get(route('admin.owners.show', $owner))->assertForbidden();

        $this->actingAs($admin);
        Livewire::test(OwnerDetail::class, ['owner' => $owner])->call('startEditing')
            ->set('whatsapp_number', '628123777888')->call('saveContact')->assertHasErrors('confirmedNumber')
            ->set('confirmedNumber', true)->call('saveContact')->assertHasNoErrors();
        $this->assertNotNull($property->fresh()->whatsapp_consent_revoked_at);
        $this->assertSame('published', $property->fresh()->publication_status->value);
        $this->get(route('catalog.show', $property))->assertNotFound();
        $this->get(route('catalog.contact', $property))->assertNotFound();
    }

    private function owner(?User $account = null): PropertyOwner
    {
        return PropertyOwner::forceCreate([
            'name' => 'Pemilik A05', 'whatsapp_number' => '628123456789', 'user_id' => $account?->id,
        ]);
    }

    private function signInAdmin(): User
    {
        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin);

        return $admin;
    }
}
