<x-layouts.public title="Wilayah">
    <x-slot:head>@vite('resources/js/property-map.js')</x-slot:head>
    @php
        $boundaries = ['regency' => 'regency', 'district' => 'districts', 'village' => 'villages'];
        $boundaryUrls = array_map(function ($name) {
            $url = "/geo/balangan/{$name}.geojson";
            $path = public_path(ltrim($url, '/'));

            return $url.'?v='.(is_file($path) ? filemtime($path) : 0);
        }, $boundaries);
    @endphp
    <div class="region-page" data-boundary-urls="{{ Js::encode($boundaryUrls) }}">
        <section class="region-hero" aria-labelledby="region-title">
            <div class="region-shell region-hero-grid">
                <div class="region-intro">
                    <h1 id="region-title">Jelajahi properti<br>di Balangan</h1>
                    <p>Pilih kecamatan atau desa untuk melihat sebaran properti sewaan, lalu buka penawaran yang menarik bagi Anda.</p>
                </div>
                <figure>
                    <img src="{{ asset('images/hero/balangan.svg') }}" alt="" width="380" height="300" fetchpriority="high">
                </figure>
            </div>
        </section>
        <livewire:property-explorer />
    </div>
</x-layouts.public>
