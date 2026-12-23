<div class="admin-dashboard owner-dashboard o02-page">
    <div class="admin-intro">
        <h1>Properti Saya</h1>
        <p class="admin-muted">Kelola dan pantau seluruh penawaran properti Anda.</p>
    </div>

    <x-owner.statistics :$stats />

    <x-card class="admin-panel a02-list o02-list">
        <h2 class="o02-list-title">
            <x-icon name="o-clipboard-document-list" class="size-6" aria-hidden="true" />
            Daftar Penawaran
        </h2>

        <div class="o02-tabs" role="group" aria-label="Status publikasi">
            @foreach ($statuses as $key => $label)
                <x-button class="btn-ghost o02-tab" :aria-pressed="$status === $key ? 'true' : 'false'"
                    wire:click="selectStatus('{{ $key }}')">
                    {{ $label }}
                    <x-badge :value="number_format($counts[$key] ?? 0, 0, ',', '.')" class="a02-badge a02-badge-neutral" />
                </x-button>
            @endforeach
        </div>

        <div x-data="{ filtersOpen: false }">
            <div class="o02-search">
                <x-admin.input aria-label="Cari penawaran" icon="o-magnifying-glass" placeholder="Cari nama atau lokasi"
                    wire:model.live.debounce.350ms="search" maxlength="100" />
                <x-button label="Filter" icon="o-funnel" class="a04-secondary" aria-controls="o02-filters"
                    x-bind:aria-expanded="filtersOpen" @click="filtersOpen = !filtersOpen" />
                <x-admin.select aria-label="Urutkan" wire:model.live="sort"
                    :options="[['id' => 'latest', 'name' => 'Terbaru'], ['id' => 'oldest', 'name' => 'Terlama']]" />
            </div>
            <div id="o02-filters" class="o02-filters" x-show="filtersOpen" x-cloak>
                <x-admin.select label="Kategori" placeholder="Semua" :options="$categories" wire:model.live="category" />
                <x-admin.select searchable prefer-below label="Kecamatan" placeholder="Semua" :options="$districts"
                    wire:model.live="district" />
                <x-admin.select label="Ketersediaan" placeholder="Semua" wire:model.live="availability"
                    :options="[['id' => 'available', 'name' => 'Tersedia'], ['id' => 'rented', 'name' => 'Tersewa']]" />
                <x-button label="Reset" class="a04-secondary" wire:click="resetFilters" />
            </div>
        </div>

        <div class="o02-toolbar" id="o02-results">
            <p class="admin-muted" aria-live="polite">{{ number_format($properties->total(), 0, ',', '.') }} penawaran</p>
            <div class="o02-view" role="group" aria-label="Tampilan penawaran">
                <x-button icon="o-squares-2x2" aria-label="Grid" class="btn-ghost btn-square"
                    :aria-pressed="$viewMode !== 'table' ? 'true' : 'false'" wire:click="selectView('grid')" />
                <x-button icon="o-list-bullet" aria-label="Tabel" class="btn-ghost btn-square"
                    :aria-pressed="$viewMode === 'table' ? 'true' : 'false'" wire:click="selectView('table')" />
            </div>
            <x-button label="Tambah Penawaran" icon="o-plus" class="a04-secondary" disabled />
        </div>

        @if ($properties->isEmpty())
            <div class="o02-empty">
                <img src="{{ asset('images/owner/first-listing.svg') }}" alt="" width="248" height="200">
                <div>
                    <h3>{{ $stats['Total Properti'] ? 'Tidak ada penawaran yang cocok.' : 'Belum ada penawaran properti.' }}</h3>
                    @if ($stats['Total Properti'])
                        <p class="admin-muted">Coba kata kunci lain atau reset filter.</p>
                        <x-button label="Reset pencarian dan filter" class="a04-secondary mt-3" wire:click="resetFilters" />
                    @else
                        <p class="admin-muted">Penawaran Anda akan muncul di sini setelah ditambahkan.</p>
                    @endif
                </div>
            </div>
        @elseif ($viewMode === 'table')
            <table class="table a02-table a02-table-labeled o02-table" role="table" aria-label="Penawaran properti" wire:key="o02-table">
                <thead>
                    <tr>
                        @foreach (['Properti', 'Lokasi', 'Harga Sewa', 'Publikasi', 'Ketersediaan', 'Aksi'] as $label)
                            <th scope="col">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                        <tr wire:key="o02-row-{{ $property->id }}">
                            <td><div class="a02-property">
                                <x-admin.property-thumbnail :$property photo-route="owner.properties.photo" />
                                <div><strong>{{ $property->title ?? 'Draf tanpa judul' }}</strong>
                                    <small class="admin-muted block">{{ $property->category?->name }}</small></div>
                            </div></td>
                            <td data-label="Lokasi">{{ $property->village?->name ?? '—' }}
                                <small class="admin-muted block">{{ $property->village?->district?->name }}</small></td>
                            <td data-label="Harga Sewa"><x-admin.property-price :$property /></td>
                            <td data-label="Publikasi"><x-admin.property-status :status="$property->publication_status" localized /></td>
                            <td data-label="Ketersediaan"><x-admin.property-status :status="$property->availability_status" /></td>
                            <td><x-owner.property-actions :$property /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="o02-grid" wire:key="o02-grid">
                @foreach ($properties as $property)
                    <article class="o02-property" wire:key="o02-card-{{ $property->id }}">
                        <div class="o02-media">
                            <x-admin.property-thumbnail :$property photo-route="owner.properties.photo" large />
                            @if ($property->category)
                                <span class="o02-category">{{ $property->category->name }}</span>
                            @endif
                            <x-owner.property-actions :$property />
                        </div>
                        <div class="o02-copy">
                            <x-admin.property-status :status="$property->publication_status" localized />
                            <h3>{{ $property->title ?? 'Draf tanpa judul' }}</h3>
                            @if ($property->village)
                                <p class="o02-location admin-muted"><x-icon name="o-map-pin" class="size-4" />
                                    {{ $property->village->name }}@if ($property->village->district), {{ $property->village->district->name }}@endif
                                </p>
                            @endif
                            <x-property-rooms :bedrooms="$property->roomCounts()['bedrooms']" :bathrooms="$property->roomCounts()['bathrooms']" />
                            <p class="o02-price"><x-admin.property-price :$property /></p>
                            <div class="o02-card-footer">
                                <x-admin.property-status :status="$property->availability_status" />
                                <x-button label="Detail" icon-right="o-arrow-right" class="a04-secondary"
                                    :aria-label="'Detail '.($property->title ?? 'Draf tanpa judul')" wire:click="inspect({{ $property->id }})" />
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
        {{ $properties->links(data: ['scrollTo' => '#o02-results']) }}
    </x-card>

    <x-owner.property-detail :$detail :$revision />
</div>
