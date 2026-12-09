<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\Livewire;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AccountAccessTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_active_roles_use_one_login_and_server_side_access_rules(): void
    {
        foreach (['admin', 'owner'] as $role) {
            Route::get('/access-test/'.$role, fn () => response()->noContent())
                ->middleware(['web', 'auth:web', 'can:access-'.$role]);
        }

        $this->getJson('/access-test/admin')->assertUnauthorized();

        foreach ([UserRole::Admin, UserRole::Owner] as $role) {
            $user = User::factory()->create(['role' => $role]);
            $otherRole = $role === UserRole::Admin ? UserRole::Owner : UserRole::Admin;

            $this->post('/login', ['email' => $user->email, 'password' => 'password', 'role' => $otherRole->value])
                ->assertRedirect($role === UserRole::Admin ? route('admin.dashboard') : '/');
            $this->assertAuthenticatedAs($user, 'web');
            $this->getJson('/access-test/'.$role->value)->assertNoContent();
            $this->getJson('/access-test/'.$otherRole->value.'?role='.$otherRole->value)->assertForbidden();
            $this->post('/logout')->assertRedirect('/');
        }

        $this->get('/access-test/owner')->assertRedirect('/login');
    }

    public function test_inactive_credentials_fail_with_the_same_error_and_rate_limit(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/login', ['email' => $user->email, 'password' => 'password', 'is_active' => true])
                ->assertUnprocessable()
                ->assertJsonPath('errors.email.0', trans('auth.failed'));
        }

        $this->postJson('/login', ['email' => $user->email, 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest('web');
    }

    public function test_livewire_rechecks_role_and_invalidates_inactive_session_before_the_action(): void
    {
        Livewire::component('account-access-probe', AccountAccessProbe::class);
        Route::get('/access-test/livewire', fn () => Blade::render('@livewire("account-access-probe")'))
            ->middleware(['web', 'auth:web', 'can:access-admin']);

        $user = User::factory()->create(['role' => UserRole::Admin]);
        $this->withSession(['private_marker' => true]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $page = $this->get('/access-test/livewire')->assertOk();
        $this->assertSame(1, preg_match('/wire:snapshot="([^"]+)"/', $page->getContent(), $snapshot));
        $update = [
            'components' => [[
                'snapshot' => html_entity_decode($snapshot[1], ENT_QUOTES, 'UTF-8'),
                'updates' => [],
                'calls' => [['path' => '', 'method' => 'run', 'params' => []]],
            ]],
        ];
        $sessionId = session()->getId();
        $csrfToken = session()->token();
        $this->withCookie(config('session.cookie'), $sessionId);

        User::query()->whereKey($user->id)->update(['role' => UserRole::Owner->value]);
        Auth::forgetGuards();
        $this->postJson(Livewire::getUpdateUri(), $update, ['X-Livewire' => 'true'])->assertForbidden();
        $this->assertAuthenticated('web');

        User::query()->whereKey($user->id)->update(['role' => UserRole::Admin->value]);
        Auth::forgetGuards();
        $this->postJson(Livewire::getUpdateUri(), $update, ['X-Livewire' => 'true'])
            ->assertOk()
            ->assertJsonPath('components.0.effects.returns.0', 'action-ran');

        User::query()->whereKey($user->id)->update(['is_active' => false]);
        Auth::forgetGuards();
        $this->postJson(Livewire::getUpdateUri(), $update, ['X-Livewire' => 'true'])
            ->assertUnauthorized()
            ->assertSessionMissing('private_marker');
        $this->assertGuest('web');
        $this->assertNotSame($sessionId, session()->getId());
        $this->assertNotSame($csrfToken, session()->token());

        User::query()->whereKey($user->id)->update(['is_active' => true]);
        Auth::forgetGuards();
        $this->getJson('/access-test/livewire')->assertUnauthorized();
    }
}

class AccountAccessProbe extends Component
{
    public function run(): string
    {
        return 'action-ran';
    }

    public function render(): string
    {
        return '<div></div>';
    }
}
