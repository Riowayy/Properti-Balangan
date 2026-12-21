@props(['title'])

<!doctype html>
<html lang="id" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Properti Balangan</title>
        <script>
            const authTheme = localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
            localStorage.setItem('mary-theme', JSON.stringify(authTheme));
            localStorage.setItem('mary-class', JSON.stringify(authTheme));
            document.documentElement.dataset.theme = authTheme;
        </script>
        @fonts('plus-jakarta-sans')
        @vite('resources/js/app.js')
        @livewireStyles
    </head>
    <body class="auth-page text-base-content">
        <div class="mx-auto grid min-h-dvh max-w-[110rem] gap-8 p-6 lg:grid-cols-[3fr_2fr]">
            <div class="grid min-w-0 grid-rows-[auto_1fr_auto] lg:py-4 lg:pl-5">
                <header class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/auth/balangan-crest.png') }}" alt=""
                            width="48" height="65" class="h-12 w-auto shrink-0 object-contain sm:h-16">
                        <div>
                            <p class="text-lg leading-tight font-bold sm:text-[1.375rem]">Properti Balangan</p>
                            <p class="mt-1 text-sm text-[var(--auth-muted)]">Kabupaten Balangan</p>
                        </div>
                    </div>
                    <x-theme-toggle class="auth-theme btn btn-ghost btn-circle size-11 border border-base-300 bg-base-100 text-[var(--auth-focus)] sm:mt-1"
                        x-init="$refs.sun.classList.replace('swap-off', 'swap-on'); $refs.moon.classList.replace('swap-on', 'swap-off'); $el.querySelector('input').setAttribute('aria-label', 'Tema gelap')"
                        x-effect="$el.querySelector('input').checked = theme === 'dark'" />
                </header>

                <main class="mx-auto w-full max-w-[26.375rem] self-center py-12" aria-labelledby="auth-title">
                    {{ $slot }}
                </main>

                <footer class="text-center text-sm text-[var(--auth-muted)]">
                    © {{ now()->year }} Properti Balangan
                </footer>
            </div>

            <figure class="hidden overflow-hidden rounded-3xl lg:grid lg:grid-rows-[minmax(0,1fr)_auto]">
                <div class="relative">
                    <img src="{{ asset('images/auth/login-house.png') }}" alt="" width="429" height="645"
                        class="absolute inset-0 size-full object-cover">
                </div>
                <figcaption class="bg-[var(--auth-caption)] px-7 py-5 text-white">
                    <p class="text-[1.75rem] leading-tight font-bold">Ruang baru, peluang baru.</p>
                    <p class="mt-1.5 max-w-[44ch] leading-relaxed text-[#e5d9cf]">Menghubungkan pemilik properti dengan calon penyewa di Kabupaten Balangan.</p>
                </figcaption>
            </figure>
        </div>
        @livewireScripts
    </body>
</html>
