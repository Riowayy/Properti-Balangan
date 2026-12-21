<div class="a02-page">
    <div class="a02-heading">
        <div class="admin-intro">
            <h1>Kelola Penawaran</h1>
            <p class="admin-muted">Cari dan kelola penawaran properti sewaan di Kabupaten Balangan.</p>
        </div>
        <x-button label="Tambah Penawaran" icon="o-plus" class="a02-primary" :link="route('admin.properties.create')" wire:navigate />
    </div>

    <section class="admin-stat-grid a02-stats" aria-label="Statistik penawaran">
        @php
            $icons = ['o-building-office-2', 'o-eye', 'o-key'];
        @endphp
        @foreach ($stats as $label => $value)
            <x-stat :title="$label" :value="number_format($value, 0, ',', '.')" :icon="$icons[$loop->index]" class="admin-stat" />
        @endforeach
    </section>

    <x-card class="admin-panel a02-list">
        <div class="a02-status-tabs" role="group" aria-label="Status publikasi">
            @foreach ($statuses as $key => $label)
                <x-button class="btn-ghost a02-tab" :aria-pressed="$status === $key ? 'true' : 'false'"
                    wire:click="selectStatus('{{ $key }}')">
                    {{ $label }}
                    <x-badge :value="number_format($counts[$key] ?? 0, 0, ',', '.')" class="a02-badge a02-badge-neutral" />
                </x-button>
            @endforeach
        </div>

        <form wire:submit="applyFilters" class="a02-filters">
            <x-admin.input label="Cari penawaran" aria-label="Cari penawaran" icon="o-magnifying-glass" placeholder="Judul atau pemilik"
                wire:model="filters.search" maxlength="100" />
            <x-admin.select label="Kategori" aria-label="Kategori" placeholder="Semua" :options="$categories" wire:model="filters.category" />
            <x-admin.select searchable label="Kecamatan" aria-label="Kecamatan" placeholder="Semua" :options="$districts" wire:model="filters.district" />
            <x-admin.select label="Ketersediaan" aria-label="Ketersediaan" placeholder="Semua" wire:model="filters.availability"
                :options="[['id' => 'available', 'name' => 'Tersedia'], ['id' => 'rented', 'name' => 'Tersewa']]" />
            <x-admin.select label="Urutkan" aria-label="Urutkan" wire:model="filters.sort"
                :options="[['id' => 'latest', 'name' => 'Terbaru'], ['id' => 'oldest', 'name' => 'Terlama']]" />
            <div class="a02-filter-actions">
                <x-button label="Reset" class="btn-ghost" wire:click="resetFilters" />
                <x-button type="submit" label="Terapkan" class="a02-primary" />
            </div>
        </form>

        <div class="a02-results-bar" id="a02-results">
            <p class="admin-muted">{{ number_format($properties->total(), 0, ',', '.') }} hasil</p>
            <span wire:loading wire:target="applyFilters,resetFilters,selectStatus,nextPage,previousPage,gotoPage,inspect,requestDelete" role="status">Memuat penawaran…</span>
        </div>
        @if ($notice !== '')
            <p class="a02-notice" role="status">{{ $notice }}</p>
        @endif
        @if (session('propertyNotice'))
            <p class="a02-notice" role="status">{{ session('propertyNotice') }}</p>
        @endif

        @if ($properties->isEmpty())
            <p class="admin-empty">Tidak ada penawaran pada daftar ini.</p>
        @else
            <table class="table a02-table" role="table" x-data
                @keydown.escape="if ($event.target.closest('details[open]')) {
                    $event.stopPropagation(); $event.target.closest('details').querySelector('summary').click();
                }">
                <thead class="text-base-content">
                    <tr>
                        @foreach (['Properti', 'Kategori', 'Lokasi', 'Pemilik', 'Harga Sewa', 'Publikasi', 'Ketersediaan', 'Aksi'] as $label)
                            <th scope="col">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($properties as $property)
                        @php($title = $property->title ?? 'Draft tanpa judul')
                        <tr wire:key="admin-property-{{ $property->id }}" class="hover:bg-base-200">
                            <td>
                                <div class="a02-property">
                                    <x-admin.property-thumbnail :$property />
                                    <strong>{{ $title }}</strong>
                                </div>
                            </td>
                            <td>{{ $property->category?->name ?? '—' }}</td>
                            <td>
                                <span>{{ $property->village?->name ?? '—' }}</span>
                                <small class="admin-muted block">{{ $property->village?->district->name }}</small>
                            </td>
                            <td>{{ $property->owner?->name ?? '—' }}</td>
                            <td><x-admin.property-price :$property /></td>
                            <td><x-admin.property-status :status="$property->publication_status" /></td>
                            <td><x-admin.property-status :status="$property->availability_status" /></td>
                            <td>
                                <x-admin.action-dropdown>
                                    <x-slot:trigger class="btn btn-ghost btn-square" aria-label="Aksi {{ $title }}">
                                        <x-icon name="o-ellipsis-horizontal" class="size-5" />
                                    </x-slot:trigger>
                                    <li><x-button class="btn-ghost" label="Lihat Detail" icon="o-eye" wire:click="inspect({{ $property->id }})" /></li>
                                    <li><x-button class="btn-ghost" label="Edit" icon="o-pencil-square"
                                        :link="route('admin.properties.edit', $property)" wire:navigate /></li>
                                    @if ($property->publication_status === \App\Enums\PublicationStatus::Pending)
                                        <li><x-button class="btn-ghost" label="Periksa" icon="o-clipboard-document-check" :link="route('admin.reviews.show', $property)" wire:navigate /></li>
                                    @endif
                                    <li><x-button class="btn-ghost a02-danger-text" label="Hapus Penawaran" icon="o-trash"
                                        wire:click="requestDelete({{ $property->id }})" /></li>
                                </x-admin.action-dropdown>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        {{ $properties->links(data: ['scrollTo' => '#a02-results']) }}
    </x-card>

    <x-drawer id="a02-detail" title="Detail Penawaran" wire:model="detailOpen" class="a02-detail-panel"
        right close-on-escape>
        <div role="region" aria-label="Detail Penawaran">
            @if ($detail)
                <x-admin.property-thumbnail :property="$detail" large />
                <h2 class="a02-detail-title">{{ $detail->title ?? 'Draft tanpa judul' }}</h2>
                <dl class="admin-details">
                    <div><dt>Publikasi</dt><dd><x-admin.property-status :status="$detail->publication_status" /></dd></div>
                    <div><dt>Ketersediaan</dt><dd><x-admin.property-status :status="$detail->availability_status" /></dd></div>
                    <div><dt>Visibilitas Publik</dt><dd>{{ $detailVisible ? 'Sedang tayang' : 'Tidak tayang' }}</dd></div>
                    <div><dt>Pemilik</dt><dd>{{ $detail->owner?->name ?? '—' }}</dd></div>
                    <div><dt>Kategori</dt><dd>{{ $detail->category?->name ?? '—' }}</dd></div>
                    <div><dt>Harga Sewa</dt><dd><x-admin.property-price :property="$detail" /></dd></div>
                    <div><dt>Lokasi</dt><dd>{{ $detail->address ?? '—' }}@if ($detail->village)<br>{{ $detail->village->name }}, {{ $detail->village->district->name }}@endif</dd></div>
                    <div><dt>Deskripsi</dt><dd>{{ $detail->description }}</dd></div>
                    @if ($detail->facilities->isNotEmpty())
                        <div><dt>Fasilitas</dt><dd>{{ $detail->facilities->pluck('name')->join(', ') }}</dd></div>
                    @endif
                </dl>
            @else
                <p class="admin-muted">Penawaran sudah tidak tersedia.</p>
            @endif
        </div>
        <x-slot:actions>
            <x-button label="Tutup Detail" class="btn-ghost" @click="close()" />
        </x-slot:actions>
    </x-drawer>

    <x-modal title="Hapus Penawaran" wire:model="deleteOpen" aria-label="Hapus Penawaran">
        @if ($deletion)
            <p>Hapus <strong>{{ $deletion->title ?? 'Draft tanpa judul' }}</strong>? Penawaran dan fotonya akan langsung disembunyikan dari situs publik. Riwayat dan foto tetap tersimpan.</p>
        @else
            <p>Penawaran sudah tidak tersedia.</p>
        @endif
        <x-slot:actions>
            <x-button label="Batal" class="btn-ghost" @click="$wire.deleteOpen = false" />
            <x-button label="Ya, Hapus" class="a02-danger" wire:click="deleteProperty" spinner :disabled="! $deletion" />
        </x-slot:actions>
    </x-modal>
</div>
