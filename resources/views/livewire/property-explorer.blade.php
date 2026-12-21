@php
    $results = $this->results;
    $summary = $results['summary'];
    $legend = $this->categories->map(fn ($category) => ['category' => $category->name, 'category_key' => $category->catalog_key])
        ->concat($results['listings'])->unique('category');
    $regionName = $this->districts->firstWhere('code', $applied['districtCode'] ?? null);
    $regionName = $regionName?->villages->firstWhere('code', $applied['villageCode'] ?? null)?->name ?? $regionName?->name ?? 'Kabupaten Balangan';
@endphp

<section class="region-shell region-explorer" aria-label="Peta dan penawaran properti" data-explorer
    x-data="{ narrow: matchMedia('(max-width: 900px)').matches }"
    @resize.window="narrow = matchMedia('(max-width: 900px)').matches">
    <x-drawer wire:model="drawer" id="region-drawer" right close-on-escape without-trap-focus class="region-sidebar">
        <div x-trap.inert.noscroll="narrow && $wire.drawer" :inert="narrow && !$wire.drawer">
            <div class="region-drawer-title">
                <strong>Filter dan hasil</strong>
                <x-button icon="o-x-mark" aria-label="Tutup filter dan hasil" class="btn-ghost btn-circle" @click="$wire.drawer = false" />
            </div>
            <form wire:submit="apply" class="region-filter" aria-labelledby="region-filter-title">
                <div class="region-panel-heading">
                    <h2 id="region-filter-title"><x-icon name="o-adjustments-horizontal" class="size-5" /> Filter wilayah</h2>
                    <button type="button" class="region-text-action" wire:click="clearFilters" wire:loading.attr="disabled">Reset</button>
                </div>
                <x-navigation-choices-offline label="Kecamatan" placeholder="Semua kecamatan" wire:model.live="district" :options="$this->districts->map->only(['code', 'name'])" option-value="code" icon-right="o-chevron-down" single searchable clearable />
                <div wire:key="region-villages-{{ is_string($district) ? $district : '' }}">
                    <x-navigation-choices-offline label="Desa / kelurahan" :placeholder="$district ? 'Semua desa / kelurahan' : 'Pilih kecamatan dahulu'" wire:model="village" :options="$this->villages->map->only(['code', 'name'])" option-value="code" icon-right="o-chevron-down" :disabled="!$district" single searchable clearable />
                </div>
                <div class="region-field-pair">
                    <x-select label="Kategori" wire:model="category" :options="$this->categories" placeholder="Semua" />
                    <x-select label="Periode" wire:model="period" :options="[['id' => 'monthly', 'name' => 'Bulanan'], ['id' => 'yearly', 'name' => 'Tahunan']]" placeholder="Semua" />
                </div>
                <div class="region-field-pair">
                    <x-input label="Harga min. (Rp)" wire:model="minimum" type="number" min="0" step="1" placeholder="0" />
                    <x-input label="Harga maks. (Rp)" wire:model="maximum" type="number" min="0" step="1" placeholder="Tanpa batas" />
                </div>
                <x-button label="Tampilkan di peta" icon="o-magnifying-glass" type="submit" class="home-primary w-full" spinner="apply" />
            </form>

            <section class="region-results" aria-labelledby="region-results-title">
                <div class="region-panel-heading">
                    <h2 id="region-results-title">Daftar properti</h2>
                    <span class="region-count">{{ $summary['total'] }}</span>
                </div>
                <div class="region-result-list">
                    @forelse ($results['listings'] as $listing)
                        <article class="region-result" wire:key="region-property-{{ $listing['id'] }}" data-property-card="{{ $listing['id'] }}">
                            @if ($listing['photo'])
                                <img src="{{ $listing['photo'] }}" alt="" width="80" height="80" loading="lazy">
                            @else
                                <span class="region-photo-fallback" aria-hidden="true"><x-icon :name="$listing['category_icon'] ?? 'o-home'" class="size-6" /></span>
                            @endif
                            <div>
                                <span class="region-result-type">{{ $listing['category'] }}</span>
                                <h3><a wire:navigate href="{{ $listing['detail'] }}">{{ $listing['title'] }}</a></h3>
                                <p>{{ $listing['place'] }}</p>
                                <x-property-rooms :bedrooms="$listing['bedrooms']" :bathrooms="$listing['bathrooms']" />
                                <strong>{{ $listing['price'] }}</strong>
                                @if ($listing['mapped'])
                                    <button type="button" data-focus-property="{{ $listing['id'] }}" class="region-text-action" @click="$wire.drawer = false">Lihat di peta</button>
                                @else
                                    <small>Pin tidak tersedia</small>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="region-empty">Tidak ada properti yang cocok. Ubah filter atau pilih wilayah lain.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </x-drawer>

    <div class="region-map-column">
        <div class="region-map-heading">
            <div><h2>Peta sebaran properti</h2><p>{{ $regionName }}</p></div>
            <x-button label="Filter & hasil" icon="o-adjustments-horizontal" class="region-drawer-trigger home-primary" @click="$wire.drawer = true" />
        </div>
        <div class="region-map-frame" data-map-frame data-maptiler-key="{{ config('services.maptiler_key') }}" wire:ignore>
            <fieldset class="region-map-tools" aria-label="Kontrol tampilan peta" data-map-tools disabled>
                <div class="region-basemaps" role="group" aria-label="Peta dasar">
                    <x-button label="Peta" data-map-streets aria-pressed="true" />
                    <x-button label="Satelit" data-map-satellite aria-pressed="false" />
                </div>
                <x-button label="Lokasi Saya" icon="o-map-pin" data-map-locate />
                <x-button icon="o-arrow-path" class="btn-square" data-map-reset aria-label="Atur ulang tampilan peta" title="Atur ulang tampilan peta" />
                <x-button icon="o-arrows-pointing-out" class="btn-square" data-map-fullscreen aria-pressed="false" aria-label="Layar penuh" title="Layar penuh" />
            </fieldset>
            <div class="region-map" data-property-map role="region" aria-label="Peta properti interaktif"></div>
            <script type="application/json" data-initial-markers>@json($results['markers'])</script>
            <template data-marker-room-counts><x-property-rooms :bedrooms="0" :bathrooms="0" /></template>
            <p data-map-status class="region-map-status" role="status">Memuat peta Balangan…</p>
            <p data-location-status class="region-map-status" role="status" hidden></p>
        </div>
        <div class="region-map-meta">
            <div class="region-summary" aria-live="polite">
                <strong>{{ $summary['total'] }} properti</strong><span>{{ $summary['mapped'] }} dengan titik di peta</span>
            </div>
            <ul class="region-legend" aria-label="Kategori dan jumlah properti">
                @foreach ($legend as $category)
                    @php($kind = $category['category_key'])
                    <li data-kind="{{ $kind }}"><span><i aria-hidden="true">{{ $kind === 'Ruko' ? 'U' : (mb_substr($kind ?? $category['category'], 0, 1)) }}</i> {{ $category['category'] }}</span><strong>{{ $summary['by_category'][$category['category']] ?? 0 }}</strong></li>
                @endforeach
            </ul>
        </div>
        <p class="region-map-key">
            <span><i class="region-key-regency" aria-hidden="true"></i> Kabupaten</span>
            <span><i class="region-key-district" aria-hidden="true"></i> Kecamatan</span>
            <span><i class="region-key-village" aria-hidden="true"></i> Desa terpilih</span>
            <span><b aria-hidden="true">3</b> Kelompok titik</span>
            <span><i class="region-key-location" aria-hidden="true"></i> Lokasi saya</span>
        </p>
    </div>
</section>
