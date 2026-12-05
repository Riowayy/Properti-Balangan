<x-layouts.public title="Beranda">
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
</x-layouts.public>
