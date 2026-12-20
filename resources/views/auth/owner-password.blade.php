<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Atur Kata Sandi | Properti Balangan</title>
        @vite('resources/js/app.js')
    </head>
    <body class="bg-base-200 text-base-content">
        <main class="mx-auto grid min-h-dvh max-w-md content-center px-5 py-8">
            <section class="rounded-box border border-base-300 bg-base-100 p-6 sm:p-8">
                <h1 class="mb-2 text-2xl font-semibold">Atur Kata Sandi</h1>
                <p class="mb-5 text-sm">Gunakan minimal 6 karakter untuk akun pemilik Anda.</p>
                <form class="space-y-4" method="POST" action="{{ route('owner.password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <x-input label="Email akun" name="email" type="email" autocomplete="username" :value="$email" readonly />
                    <x-input label="Kata sandi baru" name="password" type="password" autocomplete="new-password" minlength="6" required />
                    <x-input label="Konfirmasi kata sandi" name="password_confirmation" type="password" autocomplete="new-password" minlength="6" required />
                    <x-button label="Simpan Kata Sandi" type="submit" class="btn-primary w-full" />
                </form>
            </section>
        </main>
    </body>
</html>
