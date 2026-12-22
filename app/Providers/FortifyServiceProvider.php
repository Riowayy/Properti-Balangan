<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Http\Middleware\EnsureActiveAccount;
use App\Models\Property;
use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\Http\Responses\LoginResponse;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Fortify::ignoreRoutes();

        $this->app->singleton(LoginResponseContract::class, function (): LoginResponseContract {
            return new class extends LoginResponse
            {
                public function toResponse($request)
                {
                    if (! $request->wantsJson() && $request->user()->can('access-admin')) {
                        return redirect()->intended(route('admin.dashboard'));
                    }

                    if (! $request->wantsJson() && $request->user()->can('viewAny', Property::class)) {
                        return redirect()->intended(route('owner.dashboard'));
                    }

                    return parent::toResponse($request);
                }
            };
        });
    }

    public function boot(): void
    {
        Fortify::loginView(fn () => view('auth.login'));

        Event::listen(Login::class, function (Login $event): void {
            if ($event->guard === 'web' && $event->user instanceof User && $event->user->role === UserRole::Owner) {
                session()->put(EnsureActiveAccount::OWNER_SESSION_VERSION, (int) $event->user->session_version);
            }
        });

        Fortify::authenticateUsing(function (Request $request): ?User {
            $credentials = $request->only(Fortify::username(), 'password');
            $provider = Auth::guard('web')->getProvider();
            $user = $provider->retrieveByCredentials($credentials);

            if (! $user instanceof User || ! $provider->validateCredentials($user, $credentials) || ! $user->is_active) {
                return null;
            }

            if (config('hashing.rehash_on_login', true)) {
                $provider->rehashPasswordIfRequired($user, $credentials);
            }

            return $user;
        });

        RateLimiter::for('login', fn (Request $request): Limit => Limit::perMinute(5)
            ->by(app(LoginRateLimiter::class)->throttleKeyFor($request)));
    }
}
