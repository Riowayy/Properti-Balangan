<x-layouts.auth title="Atur Kata Sandi">
    <h1 id="auth-title" class="text-[2rem] leading-tight font-bold tracking-tight">Atur kata sandi</h1>
    <p class="mt-2.5 text-base leading-relaxed text-[var(--auth-muted)] sm:text-lg">
        Gunakan minimal 6 karakter untuk akun pemilik Anda.
    </p>

    @if ($errors->any())
        <ul id="password-errors" role="alert" class="mt-5 space-y-1 text-sm font-semibold text-[var(--auth-error)]">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif

    <form class="mt-7 space-y-4" method="POST" action="{{ route('owner.password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input label="Email akun" name="email" type="email" autocomplete="username" aria-label="Email akun"
            icon="o-envelope" class="text-base" :value="$email"
            :aria-invalid="$errors->has('email') ? 'true' : 'false'"
            :aria-describedby="$errors->has('email') ? 'password-errors' : null" readonly />
        <x-auth.password-input label="Kata sandi baru" autocomplete="new-password" minlength="6"
            :aria-invalid="$errors->has('password') ? 'true' : 'false'"
            :aria-describedby="$errors->has('password') ? 'password-errors' : null" required />
        <x-auth.password-input name="password_confirmation" label="Konfirmasi kata sandi"
            autocomplete="new-password" minlength="6" required />
        <x-button label="Simpan Kata Sandi" type="submit" class="btn-primary mt-4 h-14 w-full text-base" />
    </form>
</x-layouts.auth>