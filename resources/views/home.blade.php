@php
    $navigation = ['Beranda' => '#beranda', 'Katalog' => '#properti', 'Tentang Kami' => '#tentang', 'Panduan' => '#panduan', 'Wilayah' => '#wilayah'];
@endphp

<!doctype html>
<html lang="id" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Properti Balangan | Beranda</title>
        <script>
            const homeTheme = localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
            localStorage.setItem('mary-theme', JSON.stringify(homeTheme));
            localStorage.setItem('mary-class', JSON.stringify(homeTheme));
            document.documentElement.dataset.theme = homeTheme;
        </script>
        @fonts('plus-jakarta-sans')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="home-page" id="beranda" x-data>
        <a href="#konten" class="home-skip">Lewati ke konten</a>

        <header class="home-header">
            <div class="home-container home-header-inner">
                <a href="#beranda" class="home-brand">
                    <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
                    <span>Properti<br>Balangan</span>
                </a>

                <nav class="home-desktop-nav" aria-label="Navigasi utama">
                    @foreach ($navigation as $label => $target)
                        <a href="{{ $target }}" @if ($loop->first) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="home-header-actions">
                    <x-theme-toggle class="btn btn-ghost btn-circle home-theme"
                        x-init="$refs.sun.classList.replace('swap-off', 'swap-on'); $refs.moon.classList.replace('swap-on', 'swap-off'); $el.querySelector('input').setAttribute('aria-label', 'Tema gelap')"
                        x-effect="$el.querySelector('input').checked = theme === 'dark'" />
                    @guest('web')
                        <x-button icon="o-user-circle" link="{{ route('login') }}" aria-label="Masuk" title="Masuk" class="home-account home-login" />
                    @endguest
                    <x-button label="Mulai Cari" link="#cari" class="home-primary home-start" />
                    <details class="home-mobile-nav">
                        <summary aria-label="Menu navigasi"><x-icon name="o-bars-3" class="size-6" aria-hidden="true" /></summary>
                        <nav aria-label="Navigasi seluler">
                            @foreach ($navigation as $label => $target)
                                <a href="{{ $target }}" x-on:click="$el.closest('details').open = false" @if ($loop->first) aria-current="page" @endif>{{ $label }}</a>
                            @endforeach
                            @guest('web')
                                <a href="{{ route('login') }}">Masuk</a>
                            @endguest
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="konten">
            <section class="home-hero" aria-labelledby="judul-beranda">
                <img src="{{ asset('images/beranda/hero.webp') }}" alt="" width="1800" height="600" fetchpriority="high" class="home-hero-photo">
                <div class="home-container home-hero-content">
                    <p class="home-hero-label">Properti sewaan di Kabupaten Balangan</p>
                    <h1 id="judul-beranda">Rumah Impian Anda<br class="home-hero-break"> di Balangan</h1>
                    <p>Jelajahi rumah, kos, tanah, dan ruko untuk kebutuhan tinggal atau usaha di Balangan, Kalimantan Selatan.</p>
                    <x-button label="Cari Sekarang" icon-right="o-arrow-right" link="#cari" class="home-primary home-hero-action" />
                </div>
            </section>

            @livewire('home-preview')
        </main>

        <footer class="home-footer">
            <div class="home-container home-footer-grid">
                <section id="tentang" aria-label="Tentang Properti Balangan">
                    <a href="#beranda" class="home-brand">
                        <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
                        <span>Properti<br>Balangan</span>
                    </a>
                    <p>Informasi properti sewaan<br>di Kabupaten Balangan.</p>
                </section>
                <section aria-labelledby="footer-navigasi">
                    <h2 id="footer-navigasi">Navigasi</h2>
                    <a href="#beranda">Beranda</a>
                    <a href="#properti">Katalog</a>
                    <a href="#tentang">Tentang Kami</a>
                    @auth('web')
                        <form method="POST" action="{{ route('logout') }}" class="home-footer-logout">
                            @csrf
                            <button type="submit">Keluar</button>
                        </form>
                    @endauth
                </section>
                <section id="panduan" aria-labelledby="footer-panduan">
                    <h2 id="footer-panduan">Panduan</h2>
                    <p>Pilih kecamatan, kategori, atau periode untuk menyaring contoh properti.</p>
                    <a href="#cari">Ke Pencarian</a>
                </section>
                <section id="wilayah" aria-labelledby="footer-wilayah">
                    <h2 id="footer-wilayah">Wilayah</h2>
                    <p>Kabupaten Balangan<br>Kalimantan Selatan</p>
                </section>
            </div>
            <x-icon name="o-home-modern" class="home-footer-decoration" aria-hidden="true" />
        </footer>

        @livewireScripts
    </body>
</html>
