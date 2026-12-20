<div class="a03-page">
    <div class="admin-intro">
        <h1>Pemeriksaan Penawaran</h1>
        <p class="admin-muted">Kelola pengajuan dan riwayat pemeriksaan properti.</p>
    </div>
    @if (session('reviewNotice'))
        <p class="a02-notice" role="status">{{ session('reviewNotice') }}</p>
    @endif
    <nav class="a03-cards" aria-label="Daftar pemeriksaan">
        @foreach ([
            [false, 'admin.reviews.index', 'Menunggu Pemeriksaan', $pendingCount, 'o-clipboard-document-check'],
            [true, 'admin.reviews.history', 'Riwayat Pemeriksaan', $historyCount, 'o-clock'],
        ] as [$isHistory, $route, $label, $count, $icon])
            <a wire:navigate href="{{ route($route) }}" class="admin-panel a03-nav-card"
                @if ($history === $isHistory) aria-current="page" @endif>
                <x-stat :title="$label" :value="$count" :icon="$icon" />
            </a>
        @endforeach
    </nav>
    <x-card class="admin-panel">
        <h2>{{ $history ? 'Riwayat Keputusan' : 'Antrean Pengajuan' }}</h2>
        <form wire:submit="applyFilters" class="a03-filters">
            <x-input label="Cari pengajuan" aria-label="Cari pengajuan" placeholder="Nama properti atau pemilik" icon="o-magnifying-glass" wire:model="search" maxlength="100" />
            <x-select label="Kategori" aria-label="Kategori" placeholder="Semua" :options="$categories" wire:model="category" />
            <x-select label="Urutan" aria-label="Urutan" :options="[['id'=>'asc','name'=>'Terlama'],['id'=>'desc','name'=>'Terbaru']]" wire:model="sort" />
            <x-button type="submit" label="Terapkan" class="a02-primary" spinner="applyFilters" />
        </form>
        @if ($rows->isEmpty())
            <p class="admin-empty">Tidak ada {{ $history ? 'keputusan' : 'pengajuan' }} yang cocok.</p>
        @else
            <table class="table a03-table">
                <thead><tr><th scope="col">Properti</th><th scope="col">Status</th><th scope="col">{{ $history ? 'Tanggal keputusan' : 'Tanggal pengajuan' }}</th><th scope="col">Aksi</th></tr></thead>
                <tbody>
                    @foreach ($rows as $row)
                        @php($listing = $history ? $row->property : $row)
                        <tr wire:key="a03-row-{{ $row->id }}">
                            <td><strong>{{ $listing->title }}</strong><small class="admin-muted block">{{ $listing->owner->name }} · {{ $listing->village->district->name }} · {{ $listing->category->name }}</small></td>
                            <td><x-badge :value="$history ? ($row->decision === 'approved' ? 'Disetujui' : 'Minta revisi') : 'Menunggu'" class="a02-badge a02-badge-neutral" /></td>
                            <td>{{ ($history ? $row->created_at : $row->updated_at)->locale('id')->translatedFormat('d M Y') }}</td>
                            <td><x-button label="Preview" icon="o-eye" class="btn-outline" wire:click="preview({{ $row->id }})" :aria-label="'Preview '.$listing->title" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $rows->links() }}</div>
        @endif
    </x-card>

    <x-modal wire:model="previewOpen" title="Preview Pengajuan" subtitle="Ringkasan informasi properti" class="a03-modal" aria-label="Preview Pengajuan">
        @if ($preview)
            @php($listing = $history ? $preview->property : $preview)
            <x-admin.property-thumbnail :property="$listing" large />
            <div class="a03-preview-title">
                <h2>{{ $listing->title }}</h2>
                <x-badge :value="$listing->category->name" class="a02-badge a02-badge-neutral" />
            </div>
            <p class="a03-price"><x-admin.property-price :property="$listing" /></p>
            <dl class="a03-preview-data">
                <div><dt>Pemilik</dt><dd>{{ $listing->owner->name }}</dd></div>
                <div><dt>Lokasi</dt><dd>{{ $listing->village->name }}, {{ $listing->village->district->name }}</dd></div>
                <div><dt>{{ $history ? 'Tanggal keputusan' : 'Tanggal pengajuan' }}</dt><dd>{{ ($history ? $preview->created_at : $listing->updated_at)->locale('id')->translatedFormat('d M Y') }}</dd></div>
                <div><dt>Status</dt><dd>{{ $history ? ($preview->decision === 'approved' ? 'Disetujui' : 'Minta revisi') : 'Menunggu' }}</dd></div>
            </dl>
        @endif
        <x-slot:actions>
            <x-button label="Tutup" class="btn-outline" @click="$wire.previewOpen = false" />
            @if ($preview)
                <x-button :label="$history ? 'Buka Riwayat' : 'Buka Pemeriksaan'" icon-right="o-arrow-right" class="a02-primary"
                    :link="route($history ? 'admin.reviews.record' : 'admin.reviews.show', $preview)" wire:navigate />
            @endif
        </x-slot:actions>
    </x-modal>
</div>
