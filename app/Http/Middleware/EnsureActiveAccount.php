<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    public const OWNER_SESSION_VERSION = 'owner_session_version';

    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::guard('web');
        $user = $guard->user();

        $revoked = $user?->role === UserRole::Owner
            && (int) $request->session()->get(self::OWNER_SESSION_VERSION, 0) !== (int) $user->session_version;

        if ($user !== null && (! $user->is_active || $revoked)) {
            $guard->logoutCurrentDevice();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw new AuthenticationException(guards: ['web']);
        }

        return $next($request);
    }
}
