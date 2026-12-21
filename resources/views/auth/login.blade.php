<x-layouts.auth title="Masuk">
    <h1 id="auth-title" class="text-[2rem] leading-tight font-bold tracking-tight">Selamat datang kembali.</h1>
    <p class="mt-2.5 max-w-[33ch] text-base leading-relaxed text-[var(--auth-muted)] sm:text-lg">
        Masuk ke akun Anda untuk mengelola penawaran properti sewaan.
    </p>

    @if (session('status'))
        <p class="mt-5 text-sm font-semibold" role="status">{{ session('status') }}</p>
    @endif

    @if ($errors->any())
        <p id="login-error" role="alert" class="mt-5 text-sm font-semibold text-[var(--auth-error)]">
            Periksa email dan kata sandi, lalu coba lagi.
        </p>
    @endif

    <form class="mt-7 space-y-4" method="POST" action="{{ route('login.store') }}">
        @csrf
        <x-input label="Email" name="email" type="email" autocomplete="username" aria-label="Email"
            icon="o-envelope" placeholder="Masukkan email" class="text-base"
            :value="is_string(old('email')) ? old('email') : ''"
            :aria-invalid="$errors->has('email') ? 'true' : 'false'"
            :aria-describedby="$errors->any() ? 'login-error' : null" required />
        <x-auth.password-input label="Kata sandi" autocomplete="current-password" placeholder="Masukkan kata sandi"
            :aria-invalid="$errors->has('password') ? 'true' : 'false'"
            :aria-describedby="$errors->any() ? 'login-error' : null" required />
        <x-button label="Masuk" type="submit" class="btn-primary mt-4 h-14 w-full text-base" />
    </form>
    <p class="mt-4 text-center text-sm text-[var(--auth-muted)]">Mengalami kendala akses? Hubungi admin.</p>
</x-layouts.auth>
