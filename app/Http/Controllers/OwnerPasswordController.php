<?php

namespace App\Http\Controllers;

use App\Actions\ManageOwnerAccount;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Symfony\Component\HttpFoundation\Response;

class OwnerPasswordController
{
    public function edit(Request $request, string $token): Response
    {
        return response()->view('auth.owner-password', [
            'token' => $token,
            'email' => $request->query->getString('email'),
        ])->header('Cache-Control', 'private, no-store')->header('Referrer-Policy', 'no-referrer');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'token' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'confirmed', PasswordRule::defaults()],
        ]);
        $data['email'] = Str::lower($data['email']);

        $account = DB::transaction(function () use ($data): ?User {
            $account = User::where('email', $data['email'])->lockForUpdate()->first();
            if (! $account?->is_active || $account->role !== UserRole::Owner || ! $account->propertyOwner()->exists()) {
                return null;
            }

            $status = Password::broker()->reset($data, function (User $user, string $password) {
                ManageOwnerAccount::revokeSessions($user);
                $user->forceFill(['password' => $password])->save();
            });

            return $status === Password::PasswordReset ? $account : null;
        }, 3);

        if ($account === null) {
            return back()->withErrors(['email' => 'Tautan tidak berlaku. Minta tautan baru kepada admin.']);
        }

        event(new PasswordReset($account->refresh()));

        return redirect()->route('login')->with('status', 'Kata sandi tersimpan. Silakan masuk.');
    }
}
