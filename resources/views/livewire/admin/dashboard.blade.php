<div class="admin-dashboard">
    <div class="admin-intro">
        <h1>Ringkasan Dashboard</h1>
        <p class="admin-muted">Pantau aktivitas dan perkembangan penawaran properti sewaan.</p>
    </div>

    <section class="admin-stat-grid" aria-label="Statistik penawaran dan pemilik">
        @php
            $icons = ['o-building-office-2', 'o-clock', 'o-eye', 'o-key', 'o-document-text', 'o-users'];
        @endphp
        @foreach ($statistics as $label => $count)
            <x-stat :title="$label" :value="number_format($count, 0, ',', '.')" :icon="$icons[$loop->index]" class="admin-stat" />
        @endforeach
    </section>

    <section class="admin-charts" aria-label="Grafik penawaran" wire:ignore x-data="adminCharts">
        <div class="admin-chart-row admin-chart-row-first">
            <x-admin.chart-panel name="trend" :chart="$charts['trend']"
                title="Tren Penawaran Baru" subtitle="Jumlah penawaran dibuat per bulan · 6 bulan terakhir" />
            <x-admin.chart-panel name="status" :chart="$charts['status']"
                title="Status Publikasi" subtitle="Komposisi seluruh penawaran" />
        </div>
        <div class="admin-chart-row admin-chart-row-second">
            <x-admin.chart-panel name="categories" :chart="$charts['categories']"
                title="Kategori Properti" subtitle="Jumlah penawaran per kategori" />
            <x-admin.chart-panel name="districts" :chart="$charts['districts']"
                title="Sebaran Kecamatan" subtitle="Jumlah penawaran di delapan kecamatan" />
        </div>
    </section>

    <x-card class="admin-panel admin-pending" x-data="{ submission: null, message: '' }">
        <h2>Pengajuan Menunggu Pemeriksaan</h2>
        @if ($pending->isEmpty())
            <p class="admin-empty">Belum ada pengajuan yang menunggu pemeriksaan.</p>
        @else
            @php
                $headers = [
                    ['key' => 'title', 'label' => 'Properti'],
                    ['key' => 'owner.name', 'label' => 'Pemilik'],
                    ['key' => 'updated_at', 'label' => 'Tanggal Pengajuan'],
                    ['key' => 'publication_status', 'label' => 'Status'],
                    ['key' => 'inspection', 'label' => 'Aksi'],
                ];
            @endphp
            <div class="admin-table-region" role="region" aria-label="Pengajuan terbaru" tabindex="0">
                <x-table :$headers :rows="$pending" class="admin-table">
                    @scope('cell_updated_at', $property)
                        {{ $property->updated_at->locale('id')->translatedFormat('d M Y') }}
                    @endscope
                    @scope('cell_publication_status', $property)
                        <x-badge value="Menunggu" class="admin-pending-badge" />
                    @endscope
                    @scope('cell_inspection', $property)
                        <x-button label="Periksa" icon-right="o-arrow-right" class="btn-ghost admin-inspect"
                            aria-label="Periksa {{ $property->title }}" wire:loading.attr="disabled" wire:target="inspect"
                            @click="message = ''; try {
                                submission = await $wire.inspect({{ $property->id }});
                                if (submission) document.getElementById('admin-inspection').showModal();
                                else message = 'Pengajuan tidak tersedia. Muat ulang dashboard.';
                            } catch { message = 'Pengajuan tidak tersedia. Muat ulang dashboard.'; }" />
                    @endscope
                </x-table>
            </div>
            <p class="admin-muted" role="status" x-show="message" x-text="message"></p>
            <x-modal id="admin-inspection" title="Ringkasan Pengajuan" aria-label="Ringkasan Pengajuan" without-trap-focus wire:ignore>
                <dl class="admin-details">
                    <div><dt>Properti</dt><dd x-text="submission?.title"></dd></div>
                    <div><dt>Pemilik</dt><dd x-text="submission?.owner"></dd></div>
                    <div><dt>Alamat</dt><dd x-text="submission?.address"></dd></div>
                    <div><dt>Deskripsi</dt><dd x-text="submission?.description"></dd></div>
                </dl>
                <p class="admin-muted mt-4">Keputusan review tersedia setelah modul Pemeriksaan diterapkan.</p>
            </x-modal>
        @endif
    </x-card>
</div>
