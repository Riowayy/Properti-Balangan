<div class="a03-page">
    <div class="admin-intro">
        <h1>Pemeriksaan Penawaran</h1>
        <p class="admin-muted">Kelola pengajuan dan riwayat pemeriksaan properti.</p>
    </div>
    @if (session('reviewNotice'))
        <p class="a02-notice" role="status">{{ session('reviewNotice') }}</p>
    @endif
    <nav class="admin-stat-grid a03-cards" aria-label="Daftar pemeriksaan">
        @foreach ([
            [false, 'admin.reviews.index', 'Menunggu Pemeriksaan', $pendingCount, 'o-clipboard-document-check'],
            [true, 'admin.reviews.history', 'Riwayat Pemeriksaan', $historyCount, 'o-clock'],
        ] as [$isHistory, $route, $label, $count, $icon])
            <a wire:navigate href="{{ route($route) }}" class="a03-nav-card"
                @if ($history === $isHistory) aria-current="page" @endif>
                <x-stat :title="$label" :value="number_format($count, 0, ',', '.')" :icon="$icon" class="admin-stat" />
            </a>
        @endforeach
    </nav>
    <x-card class="admin-panel a02-list">
        <h2>{{ $history ? 'Riwayat Keputusan' : 'Antrean Pengajuan' }}</h2>
        <form wire:submit="applyFilters" class="a02-filters a03-filters">
            <x-admin.input label="Cari pengajuan" aria-label="Cari pengajuan" placeholder="Nama properti atau pemilik" icon="o-magnifying-glass" wire:model="search" maxlength="100" />
            <x-admin.select label="Kategori" aria-label="Kategori" placeholder="Semua" :options="$categories" wire:model="category" />
            <x-admin.select label="Urutan" aria-label="Urutan" :options="[['id'=>'asc','name'=>'Terlama'],['id'=>'desc','name'=>'Terbaru']]" wire:model="sort" />
            <div class="a02-filter-actions">
                <x-button type="submit" label="Terapkan" class="a02-primary" spinner="applyFilters" />
            </div>
        </form>
        <div id="a03-results" class="a02-results-bar">
            <p class="admin-muted">{{ number_format($rows->total(), 0, ',', '.') }} hasil</p>
            <span wire:loading wire:target="applyFilters,nextPage,previousPage,gotoPage,preview" role="status">Memuat pengajuan…</span>
        </div>
        @php($dateLabel = $history ? 'Tanggal keputusan' : 'Tanggal pengajuan')
        @if ($rows->isEmpty())
            <p class="admin-empty">Tidak ada {{ $history ? 'keputusan' : 'pengajuan' }} yang cocok.</p>
        @else
            <table class="table a02-table a03-table a02-table-labeled" role="table">
                <thead><tr><th scope="col">Properti</th><th scope="col">Status</th><th scope="col">{{ $dateLabel }}</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php($listing = $history ? $row->property : $row)
                        @php($title = $listing->title ?? 'Draft tanpa judul')
                        <tr wire:key="a03-row-{{ $row->id }}" class="hover:bg-base-200">
                            <td><strong>{{ $title }}</strong><small class="admin-muted block">{{ implode(' · ', array_filter([$listing->owner?->name, $listing->village?->district->name, $listing->category?->name])) }}</small></td>
                            <td data-label="Status"><x-badge :value="$history ? ($row->decision === 'approved' ? 'Disetujui' : 'Minta revisi') : 'Menunggu'" class="a02-badge a02-badge-neutral" /></td>
                            <td data-label="{{ $dateLabel }}">{{ ($history ? $row->created_at : $row->updated_at)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td><x-button label="Preview" icon="o-eye" class="btn-ghost" wire:click="preview({{ $row->id }})" :aria-label="'Preview '.$title" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <div class="a03-pagination">{{ $rows->links(data: ['scrollTo' => '#a03-results']) }}</div>
    </x-card>

    <x-modal wire:model="previewOpen" title="Preview Pengajuan" subtitle="Ringkasan informasi properti" class="a03-modal" aria-label="Preview Pengajuan">
        @if ($preview)
            @php($listing = $history ? $preview->property : $preview)
            <x-admin.property-thumbnail :property="$listing" large />
            <div class="a03-preview-title">
                <h2>{{ $listing->title ?? 'Draft tanpa judul' }}</h2>
                @if ($listing->category)
                    <x-badge :value="$listing->category->name" class="a02-badge a02-badge-neutral" />
                @endif
            </div>
            <p class="a03-price"><x-admin.property-price :property="$listing" /></p>
            <dl class="a03-preview-data">
                <div><dt>Pemilik</dt><dd>{{ $listing->owner?->name ?? '—' }}</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $listing->village ? $listing->village->name.', '.$listing->village->district->name : '—' }}</dd></div>
                <div><dt>{{ $history ? 'Tanggal keputusan' : 'Tanggal pengajuan' }}</dt><dd>{{ ($history ? $preview->created_at : $listing->updated_at)->locale('id')->translatedFormat('d M Y') }}</dd></div>
                <div><dt>Status</dt><dd>{{ $history ? ($preview->decision === 'approved' ? 'Disetujui' : 'Minta revisi') : 'Menunggu' }}</dd></div>
            </dl>
        @endif
        <x-slot:actions>
            <x-button label="Tutup" class="btn-ghost" @click="$wire.previewOpen = false" />
            @if ($preview)
                <x-button :label="$history ? 'Buka Riwayat' : 'Buka Pemeriksaan'" icon-right="o-arrow-right" class="a02-primary"
                    :link="route($history ? 'admin.reviews.record' : 'admin.reviews.show', $preview)" wire:navigate />
            @endif
        </x-slot:actions>
    </x-modal>
</div>
