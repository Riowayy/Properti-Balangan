<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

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
