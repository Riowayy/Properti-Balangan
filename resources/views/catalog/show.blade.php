<x-layouts.public :title="$property->title">
    @php
        $photos = $property->images->values();
        $photoSlides = $photos->map(fn ($photo, $index) => [
            'src' => route('catalog.photo', [$property, $photo]),
            'alt' => 'Foto '.($index + 1).' dari '.$photos->count().' untuk '.$property->title,
        ])->all();
        $catalogUrl = route('catalog.index', request()->query());
        $location = $property->village->name.', '.$property->village->district->name.', Balangan';
        $coordinates = $property->publicCoordinates();
        $latitude = $coordinates['latitude'] ?? null;
        $longitude = $coordinates['longitude'] ?? null;
        $hasCoordinates = $coordinates !== null;
        $mapsQuery = $hasCoordinates && ! $property->location_is_demo
            ? $latitude.','.$longitude
            : $property->address.', '.$location;
        $mapsUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($mapsQuery);
        $period = $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun';
        $facilityIcons = [
            'Garasi' => 'o-home-modern', 'Wi-Fi' => 'o-wifi', 'Dapur' => 'o-fire',
            'AC' => 'o-sun', 'Furniture' => 'o-archive-box', 'Akses Jalan' => 'o-map',
            'Security' => 'o-shield-check', 'Angkutan Sampah' => 'o-trash',
        ];
        $breadcrumbs = [
            ['label' => 'Katalog', 'link' => $catalogUrl],
            ['label' => 'Detail Properti'],
        ];
        $rooms = $property->roomCounts();
    @endphp
    @if ($hasCoordinates)
        <x-slot:head>@vite('resources/js/property-map.js')</x-slot:head>
    @endif

    <article class="catalog-container catalog-detail-page" x-data="{
        active: 0,
        photos: @js($photoSlides),
        openViewer() { this.$refs.viewer.showModal() },
        closeViewer() { this.$refs.viewer.close() },
        move(step) { this.active = (this.active + step + this.photos.length) % this.photos.length },
    }" @keydown.arrow-right.window="if ($refs.viewer.open) move(1)" @keydown.arrow-left.window="if ($refs.viewer.open) move(-1)">
        <nav class="catalog-detail-breadcrumbs" aria-label="Breadcrumb">
            <x-breadcrumbs :items="$breadcrumbs" separator="o-chevron-right" />
        </nav>

        <div class="catalog-detail-layout">
            <div class="catalog-detail-main">
                <section class="catalog-gallery" aria-label="Galeri foto properti">
                    @if ($photos->isNotEmpty())
                        <div class="catalog-gallery-stage">
                            <button type="button" class="catalog-gallery-open" x-on:click="openViewer()" aria-label="Perbesar foto properti">
                                <img :src="photos[active].src" :alt="photos[active].alt" width="1200" height="800" fetchpriority="high">
                            </button>
                            <span class="catalog-gallery-category">{{ $property->category->name }}</span>
                            <span class="catalog-card-status catalog-gallery-status">Tersedia</span>
                            @if ($photos->count() > 1)
                                <button type="button" class="catalog-gallery-arrow is-previous" x-on:click="move(-1)" aria-label="Foto sebelumnya">
                                    <x-icon name="o-chevron-left" aria-hidden="true" />
                                </button>
                                <button type="button" class="catalog-gallery-arrow is-next" x-on:click="move(1)" aria-label="Foto berikutnya">
                                    <x-icon name="o-chevron-right" aria-hidden="true" />
                                </button>
                            @endif
                            <span class="catalog-gallery-count" x-text="`${active + 1} / ${photos.length}`" aria-live="polite"></span>
                        </div>
                        @if ($photos->count() > 1)
                            <div class="catalog-gallery-thumbnails" aria-label="Pilih foto">
                                @foreach ($photoSlides as $index => $photo)
                                    <button type="button" class="catalog-gallery-thumbnail" x-on:click="active = {{ $index }}"
                                        x-bind:aria-current="active === {{ $index }} ? 'true' : 'false'"
                                        aria-label="Tampilkan foto {{ $index + 1 }}">
                                        <img src="{{ $photo['src'] }}" alt="" width="144" height="104" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    @else
                        <div class="catalog-gallery-empty">
                            <x-icon name="o-photo" class="size-10" aria-hidden="true" />
                            <p>Foto properti belum tersedia.</p>
                        </div>
                    @endif
                </section>

                @if ($rooms['bedrooms'] !== null || $rooms['bathrooms'] !== null)
                    <section class="catalog-detail-card catalog-detail-specifications">
                        <h2><x-icon name="o-clipboard-document-list" aria-hidden="true" /> Spesifikasi Properti</h2>
                        <x-property-rooms :bedrooms="$rooms['bedrooms']" :bathrooms="$rooms['bathrooms']" />
                    </section>
                @endif

                <section class="catalog-detail-card catalog-detail-description">
                    <h2><x-icon name="o-document-text" aria-hidden="true" /> Deskripsi properti</h2>
                    <p class="whitespace-pre-line">{{ $property->description }}</p>
                    @if ($property->payment_terms)
                        <div class="catalog-payment-terms">
                            <h3>Ketentuan pembayaran</h3>
                            <p class="whitespace-pre-line">{{ $property->payment_terms }}</p>
                        </div>
                    @endif
                </section>

                <section class="catalog-detail-card catalog-detail-facilities">
                    <h2><x-icon name="o-squares-2x2" aria-hidden="true" /> Fasilitas</h2>
                    @if ($property->facilities->isNotEmpty())
                        <ul>
                            @foreach ($property->facilities as $facility)
                                <li><x-icon :name="$facilityIcons[$facility->name] ?? 'o-check'" aria-hidden="true" /> {{ $facility->name }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p class="catalog-detail-muted">Belum ada fasilitas yang dicantumkan.</p>
                    @endif
                </section>

                <section class="catalog-detail-card catalog-detail-address">
                    <h2><x-icon name="o-map-pin" aria-hidden="true" /> Alamat properti</h2>
                    <p>{{ $property->address }}</p>
                    <p class="catalog-detail-muted">{{ $location }}</p>
                </section>
            </div>

            <aside class="catalog-detail-aside" aria-label="Informasi penawaran">
                <section class="catalog-detail-card catalog-detail-offer">
                    <p class="catalog-detail-category">{{ $property->category->name }} <span aria-hidden="true">/</span> Balangan</p>
                    <h1>{{ $property->title }}</h1>
                    <p class="catalog-detail-location"><x-icon name="o-map-pin" aria-hidden="true" /> {{ $location }}</p>
                    <p class="catalog-detail-price">Rp{{ number_format($property->rental_price, 0, ',', '.') }} <span>/ {{ $period }}</span></p>
                    <div class="catalog-detail-period"><x-icon name="o-calendar-days" aria-hidden="true" /><span>Periode sewa</span><strong>{{ $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'Bulanan' : 'Tahunan' }}</strong></div>
                    <x-button :link="route('catalog.contact', $property)" no-wire-navigate class="home-primary catalog-detail-contact">
                        <img src="{{ asset('images/whatsapp.svg') }}" alt="" width="22" height="22" aria-hidden="true">
                        <span>Hubungi via WhatsApp</span>
                    </x-button>
                    <p class="catalog-detail-contact-note">Hubungi pemilik untuk menanyakan ketersediaan dan kesepakatan sewa.</p>
                </section>

                <section class="catalog-detail-card catalog-detail-owner">
                    <h2>Informasi pemilik</h2>
                    <div class="catalog-detail-owner-row">
                        <span class="catalog-owner-mark"><x-icon name="o-user" aria-hidden="true" /></span>
                        <div><strong>{{ $property->owner->name }}</strong><p>Pemilik properti</p></div>
                    </div>
                    <p class="catalog-owner-note">Gunakan WhatsApp untuk bertanya langsung kepada pemilik mengenai penawaran ini.</p>
                </section>

                <section class="catalog-detail-card catalog-detail-map">
                    <h2><x-icon name="o-map-pin" aria-hidden="true" /> Lokasi Properti</h2>
                    @if ($hasCoordinates)
                        @if ($property->location_is_demo)
                            <p class="catalog-detail-muted">Lokasi Ilustrasi</p>
                        @endif
                        <div data-map-preview data-maptiler-key="{{ config('services.maptiler_key') }}">
                            <div class="catalog-map-preview" data-property-map data-latitude="{{ $latitude }}" data-longitude="{{ $longitude }}" role="region" aria-label="Pratinjau peta lokasi properti"></div>
                            <p class="catalog-detail-muted catalog-map-status" data-map-status role="status" hidden></p>
                        </div>
                    @else
                        <div class="catalog-map-fallback">
                            <x-icon name="o-map" aria-hidden="true" />
                            <span>Titik properti tidak tersedia</span>
                        </div>
                    @endif
                    <p>{{ $property->address }}</p>
                    <p class="catalog-detail-muted">{{ $location }}</p>
                    <x-button label="Buka di Google Maps" :link="$mapsUrl" target="_blank" rel="noopener noreferrer" class="catalog-map-link" icon-right="o-arrow-top-right-on-square" />
                </section>
            </aside>
        </div>

        @if ($photos->isNotEmpty())
            <dialog class="catalog-photo-dialog" x-ref="viewer" aria-label="Galeri foto {{ $property->title }}" @click.self="closeViewer()">
                <button type="button" class="catalog-dialog-close" x-on:click="closeViewer()" aria-label="Tutup galeri">
                    <x-icon name="o-x-mark" aria-hidden="true" />
                </button>
                <img :src="photos[active].src" :alt="photos[active].alt" width="1600" height="1000">
                @if ($photos->count() > 1)
                    <button type="button" class="catalog-gallery-arrow is-previous" x-on:click="move(-1)" aria-label="Foto sebelumnya"><x-icon name="o-chevron-left" aria-hidden="true" /></button>
                    <button type="button" class="catalog-gallery-arrow is-next" x-on:click="move(1)" aria-label="Foto berikutnya"><x-icon name="o-chevron-right" aria-hidden="true" /></button>
                @endif
                <p class="catalog-dialog-count" x-text="`${active + 1} / ${photos.length}`" aria-live="polite"></p>
            </dialog>
        @endif
    </article>
</x-layouts.public>
