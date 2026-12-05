<x-layouts.public title="Tentang Kami">
    @php
        $categories = [
            ['name' => 'Rumah', 'description' => 'Sewa rumah tinggal untuk keluarga.', 'icon' => 'o-home-modern'],
            ['name' => 'Kos', 'description' => 'Sewa kamar kos dengan berbagai fasilitas.', 'icon' => 'o-building-office-2'],
            ['name' => 'Tanah', 'description' => 'Sewa lahan untuk usaha atau keperluan lainnya.', 'icon' => 'o-map'],
            ['name' => 'Ruko', 'description' => 'Sewa ruko untuk kebutuhan usaha.', 'icon' => 'o-building-storefront'],
        ];
        $districts = ['Awayan', 'Batu Mandi', 'Halong', 'Juai', 'Lampihong', 'Paringin', 'Paringin Selatan', 'Tebing Tinggi'];
        $breadcrumbs = [
            ['label' => 'Beranda', 'link' => route('home'), 'icon' => 'o-home'],
            ['label' => 'Tentang Kami'],
        ];
    @endphp

    <div class="about-page">
        <nav class="about-breadcrumbs about-container" aria-label="Breadcrumb">
            <x-breadcrumbs :items="$breadcrumbs" separator="o-chevron-right" />
        </nav>

        <section class="about-hero" aria-labelledby="about-title">
            <img src="{{ asset('images/beranda/hero.webp') }}" alt="" width="1800" height="600" fetchpriority="high">
            <div class="about-container about-hero-copy">
                <span class="about-kicker">Tentang Kami</span>
                <h1 id="about-title">Properti Balangan</h1>
                <p>Platform informasi properti sewaan di Kabupaten Balangan yang membantu masyarakat mencari, melihat, dan menghubungi penawaran sewa dengan lebih mudah dan terstruktur.</p>
            </div>
        </section>

        <div class="about-container about-content">
            <section class="about-intro-grid" aria-label="Tujuan dan manfaat platform">
                <article class="about-intro-panel">
                    <x-icon name="o-bolt" aria-hidden="true" />
                    <div>
                        <h2>Tujuan Kami</h2>
                        <p>Menyediakan wadah promosi dan pencarian properti sewaan di Kabupaten Balangan agar informasi sewa lebih mudah ditemukan dan dipahami.</p>
                    </div>
                </article>
                <article class="about-intro-panel about-benefit-panel">
                    <x-icon name="o-sparkles" aria-hidden="true" />
                    <div>
                        <h2>Manfaat Platform</h2>
                        <ul>
                            <li><x-icon name="o-check-circle" aria-hidden="true" /> Membantu calon penyewa menemukan penawaran sesuai kebutuhan.</li>
                            <li><x-icon name="o-check-circle" aria-hidden="true" /> Membantu pemilik menyajikan informasi penawaran kepada calon penyewa.</li>
                            <li><x-icon name="o-check-circle" aria-hidden="true" /> Menata informasi properti agar mudah dibaca dan dibandingkan.</li>
                        </ul>
                    </div>
                </article>
            </section>

            <section class="about-services" aria-labelledby="about-services-title">
                <div class="about-section-intro">
                    <h2 id="about-services-title">Layanan Kami</h2>
                    <p>Jelajahi informasi sewa untuk beragam jenis properti di Kabupaten Balangan.</p>
                </div>
                <div class="about-category-grid">
                    @foreach ($categories as $category)
                        <a class="about-category" href="{{ route('catalog.index', ['category' => $category['name']]) }}">
                            <x-icon :name="$category['icon']" aria-hidden="true" />
                            <h3>{{ $category['name'] }}</h3>
                            <p>{{ $category['description'] }}</p>
                            <span>Lihat penawaran <x-icon name="o-arrow-right" aria-hidden="true" /></span>
                        </a>
                    @endforeach
                </div>
            </section>

            <section class="about-coverage" aria-labelledby="about-coverage-title">
                <div class="about-coverage-photo">
                    <img src="{{ asset('images/tugu-paringin-cutout.png') }}" alt="Tugu Paringin di Kabupaten Balangan" width="1200" height="800" loading="lazy">
                </div>
                <div class="about-coverage-copy">
                    <div class="about-coverage-heading">
                        <x-icon name="o-map-pin" aria-hidden="true" />
                        <div>
                            <h2 id="about-coverage-title">Cakupan Wilayah</h2>
                            <p>Informasi properti sewaan mencakup delapan kecamatan di Kabupaten Balangan:</p>
                        </div>
                    </div>
                    <ul class="about-district-list">
                        @foreach ($districts as $district)
                            <li><a href="{{ route('catalog.index', ['district' => $district]) }}"><x-icon name="o-map-pin" aria-hidden="true" />{{ $district }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </section>
        </div>
    </div>
</x-layouts.public>
