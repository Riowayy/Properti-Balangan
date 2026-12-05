<?php

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\Vite;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(\Illuminate\Foundation\Vite::class, Vite::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('access-admin', fn (User $user): bool => $user->is_active && $user->role === UserRole::Admin);
        Gate::define('access-owner', fn (User $user): bool => $user->is_active && $user->role === UserRole::Owner);

        Password::defaults(fn () => Password::min(6)->rules([
            function (string $attribute, mixed $value, Closure $fail): void {
                if (is_string($value) && (strlen($value) > 72 || str_contains($value, "\0"))) {
                    $fail('Kata sandi maksimal 72 byte dan tidak boleh memuat karakter NUL.');
                }
            },
        ]));
    }
}
