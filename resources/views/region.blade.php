<x-layouts.public title="Wilayah">
    <x-slot:head>@vite('resources/js/property-map.js')</x-slot:head>
    <div class="region-page">
        <section class="region-hero" aria-labelledby="region-title">
            <div class="region-shell region-hero-grid">
                <div class="region-intro">
                    <nav aria-label="Breadcrumb"><a href="{{ route('home') }}">Beranda</a> <span aria-hidden="true">›</span> <span aria-current="page">Wilayah</span></nav>
                    <h1 id="region-title">Jelajahi properti<br>di Balangan</h1>
                    <p>Pilih kecamatan atau desa untuk melihat sebaran properti sewaan, lalu buka penawaran yang menarik bagi Anda.</p>
                </div>
                <figure style="--region-hero-image: url('{{ asset('images/beranda/hero.webp') }}')">
                    <img src="{{ asset('images/tugu-paringin-cutout.png') }}" alt="Tugu Paringin di Kabupaten Balangan" width="1200" height="800" fetchpriority="high">
                    <figcaption>Ilustrasi Tugu Paringin</figcaption>
                </figure>
            </div>
        </section>
        <livewire:property-explorer />
    </div>
</x-layouts.public>
