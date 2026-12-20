<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Masuk | Properti Sewaan Balangan</title>
        @vite('resources/js/app.js')
    </head>
    <body class="bg-base-200 text-base-content">
        <main class="mx-auto grid min-h-dvh max-w-md content-center px-5 py-8">
            <section class="rounded-box border border-base-300 bg-base-100 p-6 sm:p-8" aria-labelledby="login-title">
                <h1 id="login-title" class="mb-6 text-2xl font-semibold">Masuk</h1>
                @if (session('status'))
                    <p class="mb-4 text-sm" role="status">{{ session('status') }}</p>
                @endif

                @if ($errors->any())
                    <p id="login-error" role="alert" class="mb-4 text-sm font-medium">
                        Periksa email dan kata sandi, lalu coba lagi.
                    </p>
                @endif

                <form class="space-y-4" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <x-input
                        label="Email"
                        name="email"
                        type="email"
                        autocomplete="username"
                        aria-label="Email"
                        :value="is_string(old('email')) ? old('email') : ''"
                        :aria-invalid="$errors->has('email') ? 'true' : 'false'"
                        :aria-describedby="$errors->any() ? 'login-error' : null"
                        required
                    />
                    <x-input
                        label="Kata sandi"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        aria-label="Kata sandi"
                        :aria-invalid="$errors->has('password') ? 'true' : 'false'"
                        :aria-describedby="$errors->any() ? 'login-error' : null"
                        required
                    />
                    <x-button label="Masuk" type="submit" class="btn-primary w-full" />
                </form>
            </section>
        </main>
    </body>
</html>
