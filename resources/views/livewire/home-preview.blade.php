@php
    $categories = ['Rumah' => 'o-home', 'Kos' => 'o-building-office-2', 'Tanah' => 'o-map', 'Ruko' => 'o-building-storefront'];
    $districts = ['Awayan', 'Batu Mandi', 'Halong', 'Juai', 'Lampihong', 'Paringin', 'Paringin Selatan', 'Tebing Tinggi'];
    $periods = ['bulan' => 'Bulanan', 'tahun' => 'Tahunan'];
    $filters = [
        ['district', 'Kecamatan', 'o-map-pin', array_combine($districts, $districts)],
        ['category', 'Kategori', 'o-home', array_combine(array_keys($categories), array_keys($categories))],
        ['period', 'Periode', 'o-calendar-days', $periods],
    ];
    $previews = [
        ['Rumah Minimalis Modern', 'Paringin', 'Rumah', '2.500.000', 'bulan', 'rumah-modern', 3, 2],
        ['Rumah 2 Lantai', 'Paringin Selatan', 'Rumah', '30.000.000', 'tahun', 'rumah-dua-lantai', 4, 2],
        ['Rumah Tipe 45', 'Batu Mandi', 'Rumah', '1.750.000', 'bulan', 'rumah-tipe-45', 2, 1],
        ['Kos dengan Teras', 'Lampihong', 'Kos', '750.000', 'bulan', 'kos', 1, 1],
        ['Tanah Tepi Jalan', 'Awayan', 'Tanah', '15.000.000', 'tahun', 'tanah', null, null],
        ['Ruko Satu Lantai', 'Halong', 'Ruko', '24.000.000', 'tahun', 'ruko', 0, 1],
    ];
@endphp

<div class="home-container" x-data="homePreview($wire)">
    <form id="cari" role="search" aria-label="Cari properti di katalog" action="{{ route('catalog.index') }}" class="home-search">
        <div class="home-keyword">
            <x-icon name="o-magnifying-glass" class="size-5" aria-hidden="true" />
            <label class="sr-only" for="kata-kunci">Kata kunci properti</label>
            <input id="kata-kunci" name="q" type="search" placeholder="Cari properti..." x-model="keyword" x-ref="keyword">
            <x-button type="button" icon="o-x-mark" class="btn-ghost btn-circle home-keyword-clear"
                aria-label="Hapus kata kunci" x-cloak x-show="keyword.length > 0" x-on:click="clearKeyword()" />
        </div>

        @foreach ($filters as [$field, $label, $icon, $options])
            @php
                $choices = collect(['semua' => "Semua $label"] + $options)
                    ->map(fn ($name, $id) => ['id' => $id, 'name' => $name])->values();
            @endphp
            <input type="hidden" name="{{ $field }}" x-bind:value="filters.{{ $field }} === 'semua' ? '' : filters.{{ $field }}">
            <div class="home-choice" data-field="{{ $field }}" data-label="{{ $label }}" x-init="$nextTick(() => setupChoice($el))">
                <x-choices
                    wire:model="{{ $field }}"
                    :options="$choices"
                    :prefix="$label"
                    :icon="$icon"
                    icon-right="o-chevron-down"
                    class="home-choice-trigger"
                    single no-progress />
            </div>
        @endforeach

        <x-button label="Cari" type="submit" class="home-primary home-search-submit" />
    </form>

    <section class="home-section" aria-labelledby="judul-kategori">
        <div class="home-section-heading">
            <div>
                <p class="home-section-label">Kategori Properti</p>
                <h2 id="judul-kategori">Pilih Kategori yang Anda Butuhkan</h2>
            </div>
            <button type="button" class="home-text-link" x-cloak x-show="filters.category !== 'semua'" x-on:click="resetCategory()">Semua Kategori</button>
        </div>

        <div class="home-categories" x-ref="categories">
            @foreach ($categories as $category => $icon)
                <button class="home-category" type="button" data-category="{{ $category }}" x-on:click="chooseCategory($el.dataset.category)" x-bind:aria-pressed="filters.category === $el.dataset.category">
                    <span><x-icon :name="$icon" class="size-8" aria-hidden="true" /></span>
                    {{ $category }}
                </button>
            @endforeach
        </div>
    </section>

    <section id="properti" class="home-section home-listings" aria-labelledby="judul-properti">
        <div class="home-section-heading">
            <div>
                <p class="home-section-label">Contoh Tampilan</p>
                <h2 id="judul-properti" x-ref="catalogHeading" tabindex="-1">Pilihan Properti untuk Anda</h2>
            </div>
            <button type="submit" form="cari" class="home-text-link">Lihat Semua Properti <x-icon name="o-arrow-right" class="size-4" aria-hidden="true" /></button>
        </div>

        <p class="sr-only" role="status" x-text="announcement"></p>
        <div class="home-preview-grid" x-ref="cards">
            @foreach ($previews as [$name, $district, $category, $price, $period, $image, $bedrooms, $bathrooms])
                <article class="home-card"
                    data-name="{{ $name }}" data-district="{{ $district }}" data-category="{{ $category }}"
                    data-price="Rp {{ $price }}" data-period="{{ $period }}" data-image="{{ asset("images/beranda/$image.webp") }}"
                    x-show="matches($el.dataset)">
                    <div class="home-card-media">
                        <img src="{{ asset("images/beranda/$image.webp") }}" alt="" width="550" height="463" loading="lazy">
                        <span>{{ $category }}</span>
                    </div>
                    <div class="home-card-content">
                        <h3>{{ $name }}</h3>
                        <p class="home-card-location"><x-icon name="o-map-pin" class="size-3.5" aria-hidden="true" /> {{ $district }}, Balangan</p>
                        <x-property-rooms :$bedrooms :$bathrooms />
                        <p class="home-card-price"><strong>Rp {{ $price }}</strong> <span>/{{ $period }}</span></p>
                        <x-button label="Lihat Detail" icon-right="o-arrow-right" type="button" class="home-detail"
                            aria-label="Lihat detail {{ $name }}" x-on:click="openPreview($el.closest('article').dataset)" />
                    </div>
                </article>
            @endforeach
        </div>
        <div class="home-empty" x-cloak x-show="empty">
            <p>Contoh properti tidak ditemukan.</p>
            <x-button label="Hapus Filter" type="button" class="home-primary" x-on:click="reset()" />
        </div>
    </section>
    <dialog class="modal home-preview-dialog" x-ref="previewDialog" aria-labelledby="judul-preview">
        <div class="modal-box">
            <form method="dialog">
                <x-button icon="o-x-mark" type="submit" class="btn-circle btn-ghost absolute top-2 right-2" aria-label="Tutup detail" />
            </form>
            <p class="home-section-label">Ilustrasi Properti</p>
            <h2 id="judul-preview" x-text="preview.name"></h2>
            <template x-if="preview.image">
                <img x-bind:src="preview.image" alt="" width="550" height="463">
            </template>
            <p x-text="preview.district ? preview.district + ', Balangan' : ''"></p>
            <p class="home-card-price" x-text="preview.price ? preview.price + ' /' + preview.period : ''"></p>
        </div>
        <form method="dialog" class="modal-backdrop" aria-hidden="true"><button tabindex="-1"></button></form>
    </dialog>
</div>
