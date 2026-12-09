<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class CreateAdminCommandTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_it_creates_an_active_admin_with_a_normalized_email_and_hashed_password(): void
    {
        $password = str_repeat('a', 6);

        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', '  Admin uji  ')
            ->expectsQuestion('Email admin', '  ADMIN@EXAMPLE.TEST  ')
            ->expectsQuestion('Kata sandi admin', $password)
            ->expectsQuestion('Ulangi kata sandi admin', $password)
            ->expectsOutput('Akun admin aktif berhasil dibuat.')
            ->doesntExpectOutputToContain($password)
            ->assertSuccessful();

        $admin = User::sole();
        $this->assertSame('Admin uji', $admin->name);
        $this->assertSame('admin@example.test', $admin->email);
        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue($admin->is_active);
        $this->assertNotSame($password, $admin->password);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->assertFalse(Hash::check($password.'a', $admin->password));
        $this->assertTrue($admin->can('access-admin'));

        $this->post('/login', ['email' => $admin->email, 'password' => $password])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_it_rejects_invalid_identity_input_before_asking_for_a_password(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', '   ')
            ->expectsQuestion('Email admin', 'alamat-email-salah')
            ->expectsOutput('Nama wajib diisi.')
            ->expectsOutput('Format email tidak valid.')
            ->assertFailed();

        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', str_repeat('A', 151))
            ->expectsQuestion('Email admin', 'admin@example.test')
            ->expectsOutput('Nama maksimal 150 karakter.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_rejects_a_duplicate_email_without_changing_the_existing_owner(): void
    {
        $owner = User::factory()->create(['email' => 'pemilik@example.test', 'is_active' => false])->refresh();

        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', 'Admin uji')
            ->expectsQuestion('Email admin', '  PEMILIK@EXAMPLE.TEST ')
            ->expectsOutput('Email sudah digunakan.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($owner->getAttributes(), $owner->fresh()->getAttributes());
    }

    public function test_it_rejects_passwords_shorter_than_six_characters_and_mismatched_confirmation(): void
    {
        foreach ([
            ['abcde', 'abcde', 'Kata sandi minimal 6 karakter.'],
            ['abcdef', 'abcdefg', 'Konfirmasi kata sandi tidak cocok.'],
        ] as [$password, $confirmation, $message]) {
            $this->artisan('admin:create')
                ->expectsQuestion('Nama admin', 'Admin uji')
                ->expectsQuestion('Email admin', 'admin@example.test')
                ->expectsQuestion('Kata sandi admin', $password)
                ->expectsQuestion('Ulangi kata sandi admin', $confirmation)
                ->expectsOutput($message)
                ->assertFailed();
        }

        $this->assertDatabaseCount('users', 0);
    }

    public function test_it_rejects_passwords_over_the_bcrypt_byte_limit(): void
    {
        $password = str_repeat('é', 37);

        $this->artisan('admin:create')
            ->expectsQuestion('Nama admin', 'Admin uji')
            ->expectsQuestion('Email admin', 'admin@example.test')
            ->expectsQuestion('Kata sandi admin', $password)
            ->expectsQuestion('Ulangi kata sandi admin', $password)
            ->expectsOutput('Kata sandi maksimal 72 byte dan tidak boleh memuat karakter NUL.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }

    public function test_non_interactive_mode_does_not_provision_an_account(): void
    {
        $this->artisan('admin:create', ['--no-interaction' => true])
            ->expectsOutput('Jalankan perintah ini di terminal interaktif.')
            ->assertFailed();

        $this->assertDatabaseCount('users', 0);
    }
}
