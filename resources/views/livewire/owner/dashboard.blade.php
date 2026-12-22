<div class="admin-dashboard owner-dashboard">
    <div class="a02-heading">
        <div class="admin-intro">
            <h1>Dashboard</h1>
            <p class="admin-muted">Selamat datang, {{ auth()->user()->name }}. Pantau penawaran properti Anda.</p>
        </div>
        <x-button label="Tambah Penawaran" icon="o-plus" class="a02-primary" disabled />
    </div>

    <x-admin.statistics :$stats class="owner-stats" aria-label="Statistik penawaran"
        :icons="['o-home', 'o-check', 'o-clock', 'o-exclamation-circle']" />

    @if ($stats['Perlu Revisi'] > 0)
        <section class="owner-callout owner-revision" aria-labelledby="owner-revision-title">
            <x-icon name="o-exclamation-circle" class="owner-callout-icon" />
            <div>
                <h2 id="owner-revision-title">{{ number_format($stats['Perlu Revisi'], 0, ',', '.') }} penawaran memerlukan revisi</h2>
                <p>Periksa catatan admin untuk mengetahui yang perlu diperbaiki.</p>
            </div>
            <x-button label="Lihat Revisi" icon-right="o-chevron-right" class="a02-primary"
                wire:click="$set('revisionsOpen', true)" />
        </section>
    @endif

    <x-card class="admin-panel a02-list owner-list">
        <div class="a02-heading mb-2">
            <h2 class="flex items-center gap-2">
                <x-icon name="o-clipboard-document-list" class="owner-heading-icon size-6" />
                Penawaran Terbaru
            </h2>
            <x-button label="Lihat Semua" icon-right="o-chevron-right" class="btn-ghost" disabled />
        </div>
        @if ($recent->isEmpty())
            <p class="admin-empty">Belum ada penawaran properti.</p>
        @else
            <table class="table a02-table a02-table-labeled owner-recent" role="table" aria-label="Penawaran terbaru">
                <thead>
                    <tr>
                        @foreach (['Properti', 'Harga Sewa', 'Publikasi', 'Ketersediaan', 'Aksi'] as $label)
                            <th scope="col">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recent as $property)
                        @php($title = $property->title ?? 'Draf tanpa judul')
                        <tr wire:key="owner-recent-{{ $property->id }}">
                            <td>
                                <div class="a02-property">
                                    <x-admin.property-thumbnail :$property photo-route="owner.properties.photo" />
                                    <div>
                                        <strong>{{ $title }}</strong>
                                        <span class="admin-muted flex items-center gap-1">
                                            <x-icon name="o-map-pin" class="size-4 shrink-0" />
                                            {{ $property->village?->district?->name ?? 'Lokasi belum diisi' }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Harga Sewa"><x-admin.property-price :$property /></td>
                            <td data-label="Publikasi"><x-admin.property-status :status="$property->publication_status" localized /></td>
                            <td data-label="Ketersediaan"><x-admin.property-status :status="$property->availability_status" class="owner-availability" /></td>
                            <td>
                                <x-button label="Detail" icon-right="o-chevron-right" class="btn-ghost a04-secondary"
                                    aria-label="Detail {{ $title }}" wire:click="inspect({{ $property->id }})" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <p class="admin-muted mt-3">Menampilkan {{ $recent->count() }} penawaran terbaru</p>
        @endif
    </x-card>

    @php($adminWhatsappUrl = \App\Support\AdminWhatsapp::url('Halo, saya memerlukan bantuan mengelola penawaran properti.'))
    <section class="owner-callout owner-support" aria-labelledby="owner-support-title">
        <x-icon name="o-lifebuoy" class="owner-callout-icon" />
        <div>
            <h2 id="owner-support-title">Butuh bantuan mengelola properti?</h2>
            <p class="admin-muted">{{ $adminWhatsappUrl ? 'Hubungi admin Properti Balangan melalui WhatsApp.' : 'Kontak WhatsApp admin belum tersedia.' }}</p>
        </div>
        @if ($adminWhatsappUrl)
            <x-button label="Hubungi Admin" icon-right="o-arrow-up-right" class="btn-ghost a04-secondary"
                :link="$adminWhatsappUrl" external rel="noopener noreferrer" />
        @else
            <x-button label="Hubungi Admin" class="btn-ghost a04-secondary" disabled />
        @endif
    </section>

    <x-modal title="Penawaran Perlu Revisi" aria-label="Penawaran Perlu Revisi" wire:model="revisionsOpen">
        <ul class="divide-y divide-base-300">
            @forelse ($revisions as $property)
                <li wire:key="owner-revision-{{ $property->id }}" class="a02-heading py-2">
                    <strong>{{ $property->title }}</strong>
                    <x-button label="Detail" class="btn-ghost a04-secondary" aria-label="Detail {{ $property->title }}"
                        wire:click="inspect({{ $property->id }})" />
                </li>
            @empty
                <li class="admin-muted">Tidak ada penawaran yang perlu direvisi.</li>
            @endforelse
        </ul>
        <x-slot:actions>
            <x-button label="Tutup" class="btn-ghost" @click="$wire.revisionsOpen = false" />
        </x-slot:actions>
    </x-modal>

    <x-modal title="Detail Penawaran" aria-label="Detail Penawaran" wire:model="detailOpen">
        @if ($detail)
            <div class="grid gap-3">
                @if ($detail->primaryImage)
                    <x-admin.property-thumbnail :property="$detail" photo-route="owner.properties.photo" large />
                @endif
                <h3 class="text-lg font-bold">{{ $detail->title ?? 'Draf tanpa judul' }}</h3>
                <dl class="admin-details">
                    <div><dt>Lokasi</dt><dd>{{ $detail->village?->name ?? '—' }}@if ($detail->village?->district), {{ $detail->village->district->name }}@endif</dd></div>
                    <div><dt>Harga Sewa</dt><dd><x-admin.property-price :property="$detail" /></dd></div>
                    <div><dt>Publikasi</dt><dd><x-admin.property-status :status="$detail->publication_status" localized /></dd></div>
                    <div><dt>Ketersediaan</dt><dd><x-admin.property-status :status="$detail->availability_status" /></dd></div>
                    @if ($revision)
                        <div><dt>Catatan Revisi</dt><dd>{{ $revision->notes }}</dd></div>
                    @endif
                </dl>
            </div>
        @else
            <p class="admin-muted">Penawaran sudah tidak tersedia.</p>
        @endif
        <x-slot:actions>
            <x-button label="Tutup" class="btn-ghost" @click="$wire.detailOpen = false" />
        </x-slot:actions>
    </x-modal>
</div>
