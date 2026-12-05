<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $this->assertTrue(app()->environment('testing'));
        $this->assertSame('mariadb', config('database.default'));
        $this->assertSame('properti_balangan_test', DB::connection()->getDatabaseName());

        $target = DB::selectOne('SELECT DATABASE() AS db, CURRENT_USER() AS account');

        $this->assertSame('properti_balangan_test', $target->db);
        $this->assertSame('properti_balangan_test@127.0.0.1', $target->account);
    }

    public function test_login_rotates_the_session_and_logout_invalidates_it(): void
    {
        $user = User::factory()->create();
        $this->withSession(['login_probe' => true]);
        $guestSession = session()->getId();

        $this->post('/login', [
            'email' => strtoupper($user->email),
            'password' => 'password',
        ])->assertRedirect('/');

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertNotSame($guestSession, session()->getId());
        $authenticatedSession = session()->getId();
        $authenticatedToken = session()->token();

        $this->post('/logout')->assertRedirect('/')->assertSessionMissing('login_probe');

        $this->assertGuest('web');
        $this->assertNotSame($authenticatedSession, session()->getId());
        $this->assertNotSame($authenticatedToken, session()->token());
    }

    public function test_invalid_credentials_are_rejected_and_login_is_rate_limited(): void
    {
        $user = User::factory()->create();

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/login', [
                'email' => $user->email,
                'password' => 'incorrect-password',
            ])->assertUnprocessable()->assertJsonValidationErrors('email');
        }

        $this->postJson('/login', [
            'email' => strtoupper($user->email),
            'password' => 'password',
        ])->assertTooManyRequests()->assertHeader('Retry-After');
        $this->assertGuest('web');
    }

    public function test_public_registration_and_guest_logout_are_blocked(): void
    {
        $this->get('/register')->assertNotFound();
        $this->postJson('/register')->assertNotFound();
        $this->postJson('/logout')->assertUnauthorized();
    }
}
