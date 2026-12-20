<?php

namespace App\Actions;

use App\Enums\UserRole;
use App\Mail\OwnerPasswordLink;
use App\Models\PropertyOwner;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class ManageOwnerAccount
{
    public function create(PropertyOwner $owner, mixed $email): User
    {
        Gate::authorize('update', $owner);
        Gate::authorize('create', User::class);

        return DB::transaction(function () use ($owner, $email) {
            $owner = PropertyOwner::lockForUpdate()->findOrFail($owner->id);
            if ($owner->user_id !== null) {
                throw ValidationException::withMessages(['email' => 'Pemilik sudah memiliki akun.']);
            }

            $email = $this->validateLoginEmail($email);
            try {
                $account = User::forceCreate([
                    'name' => $owner->name,
                    'email' => $email,
                    'password' => Str::random(64),
                    'role' => UserRole::Owner,
                    'is_active' => true,
                ]);
            } catch (UniqueConstraintViolationException) {
                throw ValidationException::withMessages(['email' => 'Email sudah digunakan sebagai akun login.']);
            }

            Gate::authorize('linkAccount', [$owner, $account]);
            $owner->forceFill(['user_id' => $account->id, 'email' => $email])->save();

            return $account;
        }, 3);
    }

    public function updateContact(PropertyOwner $owner, array $input, bool $confirmedNumber): void
    {
        Gate::authorize('update', $owner);
        $data = CreatePropertyOwner::validateContact($input);

        DB::transaction(function () use ($owner, $data, $confirmedNumber) {
            $owner = PropertyOwner::lockForUpdate()->findOrFail($owner->id);
            $account = $owner->user()->lockForUpdate()->first();
            $email = $data['email'] ?? null;

            if ($account) {
                Gate::authorize('linkAccount', [$owner, $account]);
                $email = $this->validateLoginEmail($email, $account);
                if ($account->email !== $email) {
                    Password::broker()->deleteToken($account);
                    self::revokeSessions($account);
                    $account->email_verified_at = null;
                }
                try {
                    $account->forceFill(['name' => $data['name'], 'email' => $email])->save();
                } catch (UniqueConstraintViolationException) {
                    throw ValidationException::withMessages(['email' => 'Email sudah digunakan sebagai akun login.']);
                }
            }

            if ($owner->whatsapp_number !== $data['whatsapp_number']) {
                if (! $confirmedNumber) {
                    throw ValidationException::withMessages(['confirmedNumber' => 'Konfirmasikan nomor baru dengan pemilik.']);
                }
                $owner->properties()->withTrashed()
                    ->whereNotNull('whatsapp_consent_at')->whereNull('whatsapp_consent_revoked_at')
                    ->update(['whatsapp_consent_revoked_at' => DB::raw('GREATEST(CURRENT_TIMESTAMP, whatsapp_consent_at)')]);
            }

            $owner->forceFill(array_replace($data, ['email' => $email]))->save();
        }, 3);
    }

    public function setActive(PropertyOwner $owner, bool $active): void
    {
        Gate::authorize('update', $owner);

        DB::transaction(function () use ($owner, $active) {
            $account = $owner->user()->lockForUpdate()->firstOrFail();
            Gate::authorize('deactivate', $account);
            if (! $active) {
                Password::broker()->deleteToken($account);
                self::revokeSessions($account);
            }
            $account->forceFill(['is_active' => $active])->save();
        }, 3);
    }

    public function sendLink(User $account, bool $reset = false): string
    {
        Gate::authorize('resetPassword', $account);
        $broker = Password::broker();
        [$account, $token] = DB::transaction(function () use ($account, $broker) {
            $account = User::lockForUpdate()->findOrFail($account->id);
            abort_unless($account->is_active, 409);

            return [$account, $broker->getRepository()->recentlyCreatedToken($account) ? null : $broker->createToken($account)];
        });

        if ($token === null) {
            return 'Tunggu satu menit sebelum mengirim tautan baru.';
        }

        try {
            Mail::to($account->email)->send(new OwnerPasswordLink($account, $token, $reset));
        } catch (Throwable $exception) {
            logger()->warning('Pengiriman tautan akun pemilik gagal.', ['user_id' => $account->id, 'exception_type' => $exception::class]);

            return 'Email gagal dikirim. Akun tetap tersimpan. Coba kirim ulang setelah satu menit.';
        }

        return 'Tautan pengaturan kata sandi telah dikirim.';
    }

    public static function revokeSessions(User $account): void
    {
        $account->session_version = (int) $account->session_version + 1;
        $account->setRememberToken(Str::random(60));
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $account->id)->delete();
        }
    }

    private function validateLoginEmail(mixed $email, ?User $account = null): string
    {
        $email = is_string($email) ? Str::lower(trim($email)) : $email;

        return Validator::validate(['email' => $email], [
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($account)],
        ], [
            'email.required' => 'Email wajib diisi untuk akun login.',
            'email.unique' => 'Email sudah digunakan sebagai akun login.',
        ])['email'];
    }
}
