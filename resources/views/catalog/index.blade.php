@php
    $villageOptions = $districts->mapWithKeys(fn ($district) => [
        $district->name => $district->villages->map(fn ($village) => ['id' => $village->id, 'name' => $village->name]),
    ]);
    $currentVillages = $villageOptions->get($filters['district'], collect());
    $hasFilters = collect($filters)->except(['sort', 'page'])
        ->contains(fn ($value) => $value !== null && $value !== '' && $value !== []);
    $returnFilters = array_filter($filters, fn ($value) => $value !== null && $value !== '' && $value !== []);
    $priceError = $filterErrors->first('min_price') ?: $filterErrors->first('max_price') ?: $filterErrors->first('period');
    $sortOptions = ['latest' => 'Terbaru', 'price_asc' => 'Harga Terendah', 'price_desc' => 'Harga Tertinggi'];
    $facilityIcons = [
        'Garasi' => 'o-home-modern', 'Wi-Fi' => 'o-wifi', 'Dapur' => 'o-fire',
        'AC' => 'o-sun', 'Furniture' => 'o-archive-box', 'Akses Jalan' => 'o-map',
        'Security' => 'o-shield-check', 'Angkutan Sampah' => 'o-trash',
    ];
@endphp

<x-layouts.public title="Katalog">
    <header class="catalog-heading">
        <div class="catalog-container catalog-heading-layout">
            <div>
                <h1>Katalog Properti Balangan</h1>
                <p>Cari rumah, kos, tanah, dan ruko berdasarkan lokasi dan anggaran sewa.</p>
            </div>
            <div class="catalog-heading-art" aria-hidden="true">
                @foreach (['rumah-tipe-45', 'kos', 'ruko'] as $illustration)
                    <img src="{{ asset('images/beranda/'.$illustration.'.webp') }}" alt="" width="550" height="463">
                @endforeach
            </div>
        </div>
    </header>

    <form action="{{ route('catalog.index') }}" method="get" class="catalog-container catalog-layout"
        x-data="catalogFilters(@js($filters['district']), @js($filters['period']), @js($villageOptions), @js($filters['sort']), @js($filterErrors->any()))">
        <input type="hidden" name="sort" x-ref="sort" x-bind:value="sort" value="{{ $filters['sort'] }}">
        <aside class="catalog-sidebar" aria-labelledby="judul-filter">
            <button class="catalog-filter-toggle" type="button" aria-controls="panel-filter"
                x-bind:aria-expanded="expanded" x-on:click="expanded = !expanded">
                <x-icon name="o-adjustments-horizontal" aria-hidden="true" /> Filter Pencarian
                <x-icon name="o-chevron-down" aria-hidden="true" />
            </button>

            <div id="panel-filter" class="catalog-filter-panel" x-bind:data-expanded="String(expanded)">
                <div class="catalog-filter-heading">
                    <h2 id="judul-filter"><x-icon name="o-adjustments-horizontal" aria-hidden="true" /> Filter Pencarian</h2>
                    <a href="{{ route('catalog.index') }}">Reset</a>
                </div>

                <fieldset class="catalog-filter-group">
                    <legend>Kategori Properti</legend>
                    <div class="catalog-category-options">
                        @foreach (['' => 'Semua'] + array_combine($categories, $categories) as $value => $label)
                            <label>
                                <input class="sr-only" type="radio" name="category" value="{{ $value }}" @checked($filters['category'] === $value)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <fieldset class="catalog-filter-group">
                    <legend>Lokasi</legend>
                    <label for="catalog-district">Kecamatan</label>
                    <div class="catalog-select">
                        <x-icon name="o-map-pin" aria-hidden="true" />
                        <select id="catalog-district" name="district" class="catalog-input" x-model="district"
                            x-on:change="$refs.village.replaceChildren(new Option($el.value ? 'Semua desa/kelurahan' : 'Pilih kecamatan dahulu', ''), ...(villages[$el.value] || []).map(item => new Option(item.name, item.id)))">
                            <option value="">Semua kecamatan</option>
                            @foreach ($districts as $district)
                                <option value="{{ $district->name }}" @selected($filters['district'] === $district->name)>{{ $district->name }}</option>
                            @endforeach
                        </select>
                        <x-icon name="o-chevron-down" aria-hidden="true" />
                    </div>
                    <label for="catalog-village">Desa/Kelurahan</label>
                    <div class="catalog-select">
                        <x-icon name="o-map" aria-hidden="true" />
                        <select id="catalog-village" name="village" class="catalog-input" x-ref="village" x-bind:disabled="!district"
                            @disabled($filters['district'] === '')>
                            <option value="" x-text="district ? 'Semua desa/kelurahan' : 'Pilih kecamatan dahulu'">{{ $filters['district'] ? 'Semua desa/kelurahan' : 'Pilih kecamatan dahulu' }}</option>
                            @foreach ($currentVillages as $village)
                                <option value="{{ $village['id'] }}" @selected($filters['village'] == $village['id'])>{{ $village['name'] }}</option>
                            @endforeach
                        </select>
                        <x-icon name="o-chevron-down" aria-hidden="true" />
                    </div>
                </fieldset>

                <fieldset class="catalog-filter-group">
                    <legend>Periode Sewa</legend>
                    @foreach (['' => 'Semua Periode', 'bulan' => 'Bulanan', 'tahun' => 'Tahunan'] as $value => $label)
                        <label class="catalog-check">
                            <input type="radio" name="period" value="{{ $value }}" x-model="period"
                                x-on:change="changePeriod($el.value)"
                                @if ($value === 'bulan') x-ref="monthlyPeriod" @endif
                                @checked($filters['period'] === $value)>
                            {{ $label }}
                        </label>
                    @endforeach
                    <p class="catalog-field-error" role="status" x-cloak x-show="pendingSort">Pilih Bulanan atau Tahunan untuk menerapkan urutan harga.</p>
                </fieldset>

                <fieldset class="catalog-filter-group">
                    <legend>Rentang Harga (Rp)</legend>
                    <div class="catalog-price-fields">
                        @foreach (['min_price' => ['Minimum', '0'], 'max_price' => ['Maksimum', 'Tanpa batas']] as $name => [$label, $placeholder])
                            <label for="{{ $name }}">
                                <span>{{ $label }}</span>
                                <input id="{{ $name }}" name="{{ $name }}" class="catalog-input" type="number" inputmode="numeric"
                                    min="0" max="999999999999999" step="1" placeholder="{{ $placeholder }}"
                                    value="{{ $priceInputs[$name] ?? '' }}"
                                    @if ($filterErrors->has($name)) aria-invalid="true" @endif
                                    aria-describedby="hint-harga{{ $priceError ? ' harga-error' : '' }}">
                            </label>
                        @endforeach
                    </div>
                    <p id="hint-harga" class="catalog-hint" x-text="period === 'bulan' ? 'Harga per bulan. Satu batas boleh dikosongkan.' : period === 'tahun' ? 'Harga per tahun. Satu batas boleh dikosongkan.' : 'Pilih Bulanan atau Tahunan untuk menerapkan rentang.'">
                        Pilih Bulanan atau Tahunan untuk menerapkan rentang.
                    </p>
                    @if ($priceError)
                        <p id="harga-error" class="catalog-field-error" role="alert">{{ $priceError }}</p>
                    @endif
                </fieldset>

                <fieldset class="catalog-filter-group">
                    <legend>Fasilitas</legend>
                    <div class="catalog-facility-options">
                        @foreach ($facilities as $facility)
                            <label class="catalog-check">
                                <input type="checkbox" name="facilities[]" value="{{ $facility }}" @checked(in_array($facility, $filters['facilities'], true))>
                                <x-icon :name="$facilityIcons[$facility]" aria-hidden="true" />
                                {{ $facility }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="catalog-filter-actions">
                    <x-button label="Terapkan Filter" icon="o-funnel" type="submit" class="home-primary" />
                    <a href="{{ route('catalog.index') }}" class="catalog-reset"><x-icon name="o-arrow-path" aria-hidden="true" /> Reset Filter</a>
                </div>
            </div>
        </aside>

        <section class="catalog-results" id="cari" aria-labelledby="judul-hasil">
            <div class="catalog-search" role="search">
                <div class="catalog-search-field">
                    <x-icon name="o-magnifying-glass" aria-hidden="true" />
                    <label class="sr-only" for="catalog-query">Cari properti atau lokasi</label>
                    <input id="catalog-query" type="search" name="q" value="{{ $filters['q'] }}" maxlength="100" placeholder="Cari properti atau lokasi">
                </div>
                <x-button label="Cari" type="submit" class="home-primary" />
            </div>

            <div class="catalog-results-heading">
                <div>
                    <h2 id="judul-hasil">{{ $filters['category'] ?: 'Semua Properti' }}</h2>
                    @if ($properties)
                        <p>{{ $properties->firstItem() ? 'Menampilkan '.$properties->firstItem().'–'.$properties->lastItem().' dari '.$properties->total().' properti' : $properties->total().' properti ditemukan' }}</p>
                    @endif
                </div>
                <details class="catalog-sort" x-ref="sortMenu" x-on:click.outside="$el.open = false"
                    x-on:keydown.escape.stop.prevent="$el.open = false; $refs.sortTrigger.focus()">
                    <summary x-ref="sortTrigger">
                        <x-icon name="o-bars-arrow-down" aria-hidden="true" />
                        <span>Urutkan</span>
                        <strong x-text="@js($sortOptions)[sort]">{{ $sortOptions[$filters['sort']] }}</strong>
                        <x-icon name="o-chevron-down" aria-hidden="true" />
                    </summary>
                    <div class="catalog-sort-options">
                        @foreach ($sortOptions as $value => $label)
                            <button type="button" x-on:click="applySort(@js($value))" x-bind:aria-pressed="sort === @js($value)">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </details>
            </div>

            @if ($filterErrors->any())
                <div class="catalog-empty" role="alert">
                    <x-icon name="o-exclamation-circle" class="h-9 w-9" aria-hidden="true" />
                    <h3>Periksa kembali filter</h3>
                    <p>{{ $filterErrors->first() === $priceError ? 'Perbaiki rentang harga di panel filter, lalu coba lagi.' : $filterErrors->first() }}</p>
                    <a class="home-text-link" href="{{ route('catalog.index') }}">Reset Filter</a>
                </div>
            @elseif ($properties->isEmpty())
                <div class="catalog-empty">
                    <x-icon name="o-magnifying-glass" class="h-9 w-9" aria-hidden="true" />
                    @if ($properties->total())
                        <h3>Halaman ini kosong</h3>
                        <p>Kembali ke halaman pertama untuk melihat hasil pencarian.</p>
                        <a class="home-text-link" href="{{ $properties->url(1) }}">Ke Halaman Pertama</a>
                    @elseif ($hasFilters)
                        <h3>Belum ada properti yang cocok</h3>
                        <p>Hapus filter atau coba kata kunci dan wilayah lain.</p>
                        <a class="home-text-link" href="{{ route('catalog.index') }}">Lihat semua properti</a>
                    @else
                        <h3>Belum ada properti tersedia</h3>
                        <p>Penawaran yang masih tersedia akan tampil setelah dipublikasikan.</p>
                    @endif
                </div>
            @else
                <div class="catalog-grid">
                    @foreach ($properties as $property)
                        <article class="catalog-card">
                            <div class="catalog-card-media">
                                @if ($property->primaryImage)
                                    <img src="{{ route('catalog.photo', [$property, $property->primaryImage]) }}" alt="" width="400" height="170" loading="lazy">
                                @else
                                    <x-icon name="o-photo" class="h-9 w-9" aria-hidden="true" />
                                @endif
                                <span class="catalog-card-category">{{ $property->category->name }}</span>
                                <span class="catalog-card-status">Tersedia</span>
                            </div>
                            <div class="catalog-card-body">
                                <h3>{{ $property->title }}</h3>
                                <p class="catalog-card-location"><x-icon name="o-map-pin" aria-hidden="true" /> {{ $property->village->name }}, {{ $property->village->district->name }}</p>
                                @php($rooms = $property->roomCounts())
                                <x-property-rooms :bedrooms="$rooms['bedrooms']" :bathrooms="$rooms['bathrooms']" />
                                <ul class="catalog-card-facilities" aria-label="Fasilitas">
                                    @foreach ($property->facilities->sortBy(fn ($facility) => array_search($facility->name, $facilities, true))->take(3) as $facility)
                                        <li><x-icon :name="$facilityIcons[$facility->name] ?? 'o-check'" aria-hidden="true" /> {{ $facility->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="catalog-card-bottom">
                                <p>Rp{{ number_format($property->rental_price, 0, ',', '.') }} <span>/ {{ $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun' }}</span></p>
                                <x-button label="Lihat Detail" icon-right="o-arrow-right" class="home-detail"
                                    aria-label="Lihat detail {{ $property->title }}" :link="route('catalog.show', ['property' => $property->id] + $returnFilters)" />
                            </div>
                        </article>
                    @endforeach
                </div>
                {{ $properties->onEachSide(1)->links('catalog.pagination') }}
            @endif
        </section>
    </form>
</x-layouts.public>
