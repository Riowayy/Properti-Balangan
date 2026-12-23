<div class="admin-dashboard owner-dashboard">
    <section class="owner-welcome" aria-labelledby="owner-welcome-title">
        <img src="{{ asset('images/hero/owner-dashboard-v2.1.webp') }}" alt="" width="2172" height="724"
            fetchpriority="high">
        <div class="owner-welcome-copy">
            <h1 id="owner-welcome-title">Selamat datang, {{ auth()->user()->name }}.</h1>
            <p>Pantau status penawaran dan tindak lanjuti hasil pemeriksaan properti Anda.</p>
        </div>
    </section>

    <dl class="owner-stats" aria-label="Statistik penawaran">
        @foreach ([
            'Total Properti' => ['o-home', 'Seluruh penawaran Anda', 'total'],
            'Dipublikasikan' => ['o-check-circle', 'Berstatus terbit', 'live'],
            'Menunggu Pemeriksaan' => ['o-clock', 'Dalam antrean admin', 'waiting'],
            'Perlu Revisi' => ['o-pencil-square', 'Perlu ditindaklanjuti', 'revision'],
        ] as $label => [$icon, $description, $tone])
            <x-owner.stat :$label :$icon :$description :$tone :value="$stats[$label]" />
        @endforeach
    </dl>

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

    <x-card class="admin-panel a02-list owner-list" role="region" aria-labelledby="owner-recent-title">
        <div class="owner-list-header">
            <x-icon name="o-clipboard-document-list" class="owner-heading-icon size-7" aria-hidden="true" />
            <div>
                <h2 id="owner-recent-title">Penawaran Terbaru</h2>
                <p class="admin-muted">Pantau aktivitas penawaran properti Anda.</p>
            </div>
            <x-button label="Lihat Semua" icon-right="o-chevron-right" class="a04-secondary" disabled />
        </div>
        @if ($recent->isEmpty())
            <div class="owner-empty">
                <img src="{{ asset('images/owner/first-listing.svg') }}" alt="" width="248" height="200">
                <div>
                    <h3>Belum ada penawaran properti.</h3>
                    <p class="admin-muted">Penawaran Anda akan muncul di sini setelah ditambahkan. Hubungi admin jika ingin mulai mempromosikan properti.</p>
                    <x-button label="Buat Penawaran Pertama" icon="o-plus" class="a04-secondary" disabled />
                </div>
            </div>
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
        <span class="owner-support-mark">
            <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 13v-2a9 9 0 0 1 18 0v5a5 5 0 0 1-5 5h-3" />
                <rect x="3" y="11" width="4" height="7" rx="2" fill="currentColor" />
                <rect x="17" y="11" width="4" height="7" rx="2" fill="currentColor" />
                <path d="M11 21h2" stroke-width="3" />
            </svg>
        </span>
        <div class="owner-support-copy">
            <span>Dukungan Pemilik</span>
            <h2 id="owner-support-title">Kami siap membantu Anda.</h2>
            <p class="admin-muted">{{ $adminWhatsappUrl ? 'Butuh bantuan pengajuan atau pengelolaan penawaran properti?' : 'Kontak WhatsApp admin belum tersedia.' }}</p>
        </div>
        @if ($adminWhatsappUrl)
            <x-button icon-right="o-arrow-up-right" class="a02-primary" :link="$adminWhatsappUrl"
                external rel="noopener noreferrer">
                <x-public.whatsapp-mark class="owner-whatsapp size-5" />
                Hubungi Admin
            </x-button>
        @else
            <x-button label="Hubungi Admin" class="a04-secondary" disabled />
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
