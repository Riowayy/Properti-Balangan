@php
    $categoryNames = $categories->pluck('name')->all();
    $districts = ['Awayan', 'Batu Mandi', 'Halong', 'Juai', 'Lampihong', 'Paringin', 'Paringin Selatan', 'Tebing Tinggi'];
    $periods = ['bulan' => 'Bulanan', 'tahun' => 'Tahunan'];
    $filters = [
        ['district', 'Kecamatan', 'o-map-pin', array_combine($districts, $districts)],
        ['category', 'Kategori', 'o-home', array_combine($categoryNames, $categoryNames)],
        ['period', 'Periode', 'o-calendar-days', $periods],
    ];
@endphp

<div class="home-container" x-data="homePreview($wire)" x-init="$nextTick(() => applyFilters())">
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
                <x-navigation-choices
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
            @foreach ($categories as $category)
                <button class="home-category" type="button" data-category="{{ $category->name }}" x-on:click="chooseCategory($el.dataset.category)" x-bind:aria-pressed="filters.category === $el.dataset.category">
                    <span><x-icon :name="$category->icon ?? 'o-building-office-2'" class="size-8" aria-hidden="true" /></span>
                    {{ $category->name }}
                </button>
            @endforeach
        </div>
    </section>

    <section id="properti" class="home-section home-listings" aria-labelledby="judul-properti">
        <div class="home-section-heading">
            <div>
                <p class="home-section-label">Penawaran Terbaru</p>
                <h2 id="judul-properti" x-ref="catalogHeading" tabindex="-1">Pilihan Properti untuk Anda</h2>
            </div>
            <button type="submit" form="cari" class="home-text-link">Lihat Semua Properti <x-icon name="o-arrow-right" class="size-4" aria-hidden="true" /></button>
        </div>

        <p class="sr-only" role="status" x-text="announcement"></p>
        <div class="home-preview-grid" x-ref="cards">
            @foreach ($previews as $property)
                @php
                    $name = $property->title;
                    $category = $property->category->name;
                    $district = $property->village->district->name;
                    $price = number_format((int) $property->rental_price, 0, ',', '.');
                    $period = $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun';
                    $rooms = $property->roomCounts();
                @endphp
                <article class="home-card" wire:key="home-property-{{ $property->id }}"
                    data-name="{{ $name }}" data-district="{{ $district }}" data-category="{{ $category }}" data-period="{{ $period }}"
                    x-show="matches($el.dataset)">
                    <div class="home-card-media">
                        @if ($property->primaryImage)
                            <img src="{{ route('catalog.photo', [$property, $property->primaryImage]) }}" alt="" width="550" height="463" loading="lazy">
                        @endif
                        <span>{{ $category }}</span>
                    </div>
                    <div class="home-card-content">
                        <h3>{{ $name }}</h3>
                        <p class="home-card-location"><x-icon name="o-map-pin" class="size-3.5" aria-hidden="true" /> {{ $district }}, Balangan</p>
                        <x-property-rooms :bedrooms="$rooms['bedrooms']" :bathrooms="$rooms['bathrooms']" />
                        <p class="home-card-price"><strong>Rp {{ $price }}</strong> <span>/{{ $period }}</span></p>
                        <x-button label="Lihat Detail" icon-right="o-arrow-right" wire:navigate :link="route('catalog.show', $property)" class="home-detail"
                            aria-label="Lihat detail {{ $name }}" />
                    </div>
                </article>
            @endforeach
        </div>
        <div class="home-empty" x-cloak x-show="empty">
            <p>Properti tidak ditemukan.</p>
            <x-button label="Hapus Filter" type="button" class="home-primary" x-on:click="reset()" />
        </div>
    </section>
</div>
