<div class="a03-page">
    <div class="admin-intro">
        <x-button label="Kembali" icon="o-arrow-left" class="btn-ghost" :link="route($record ? 'admin.reviews.history' : 'admin.reviews.index')" wire:navigate />
        <h1>{{ $listing->title ?? 'Draft tanpa judul' }}</h1>
        <p class="admin-muted">{{ implode(' · ', array_filter([$listing->category?->name, $listing->village?->district->name])) }}</p>
    </div>
    @if ($record)
        <p class="a02-notice">{{ $record->decision === 'approved' ? 'Disetujui' : 'Revisi diminta' }} · {{ $record->created_at->locale('id')->translatedFormat('d M Y') }}. Informasi properti mengikuti data terkini.</p>
    @elseif (! $editable)
        <p class="a02-notice">Pengajuan telah berubah. Buka kembali dari antrean.</p>
    @endif

    <div class="a03-detail">
        <div class="a03-stack">
            <x-card class="admin-panel">
                <h2>Galeri Properti</h2>
                @if ($listing->images->isNotEmpty())
                    <div class="a03-gallery" x-data="{ photo: 0 }">
                        @foreach ($listing->images as $image)
                            <template x-if="photo === {{ $loop->index }}">
                                <img src="{{ route('admin.properties.photo', [$listing, $image]) }}" alt="Foto {{ $loop->iteration }} {{ $listing->title }}">
                            </template>
                        @endforeach
                        @if ($listing->images->count() > 1)
                            <div class="a03-photo-controls" aria-label="Pilih foto">
                                @foreach ($listing->images as $image)
                                    <x-button :label="(string) $loop->iteration" :aria-label="'Foto '.$loop->iteration" class="btn-ghost a02-tab"
                                        x-bind:aria-pressed="photo === {{ $loop->index }}" @click="photo = {{ $loop->index }}" />
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <p class="admin-empty">Belum ada foto properti.</p>
                @endif
            </x-card>
            <x-card class="admin-panel">
                <h2>Informasi Properti</h2>
                <p class="a03-price"><x-admin.property-price :property="$listing" /></p>
                <dl class="admin-details">
                    <div><dt>Kategori</dt><dd>{{ $listing->category?->name ?? '—' }}</dd></div>
                    @foreach ($listing->roomCounts() as $room => $count)
                        @if ($count !== null)
                            <div><dt>{{ $room === 'bedrooms' ? 'Kamar tidur' : 'Kamar mandi' }}</dt><dd>{{ $count }}</dd></div>
                        @endif
                    @endforeach
                    @if ($listing->payment_terms)<div><dt>Ketentuan pembayaran</dt><dd>{{ $listing->payment_terms }}</dd></div>@endif
                    <div><dt>Deskripsi</dt><dd class="whitespace-pre-line">{{ $listing->description }}</dd></div>
                    <div><dt>Fasilitas</dt><dd>{{ $listing->facilities->pluck('name')->join(', ') ?: 'Belum dicantumkan' }}</dd></div>
                    <div><dt>Alamat</dt><dd>{{ $listing->address ?? '—' }}@if ($listing->village)<br>{{ $listing->village->name }}, {{ $listing->village->district->name }}@endif</dd></div>
                    @if ($point = $listing->publicCoordinates())
                        <div><dt>Lokasi berizin</dt><dd>{{ implode(', ', $point) }}</dd></div>
                    @endif
                </dl>
            </x-card>
        </div>
        <div class="a03-stack">
            <x-card class="admin-panel">
                <h2>Informasi Pemilik</h2>
                <dl class="admin-details">
                    <div><dt>Nama</dt><dd>{{ $listing->owner?->name ?? '—' }}</dd></div>
                    <div><dt>WhatsApp</dt><dd>{{ $listing->owner?->whatsapp_number ?? '—' }}</dd></div>
                    <div><dt>Ketersediaan yang diajukan</dt><dd><x-admin.property-status :status="$listing->requested_availability_status ?? $listing->availability_status" /></dd></div>
                </dl>
            </x-card>
            <x-card class="admin-panel">
                <h2>Persetujuan Pemilik</h2>
                <dl class="admin-details">
                    @foreach (['publication' => 'Publikasi', 'whatsapp' => 'WhatsApp'] as $field => $label)
                        <div><dt>{{ $label }}</dt><dd>{{ $checks['Persetujuan '.$label] ? 'Berlaku' : 'Belum berlaku' }}
                        @if ($listing->{$field.'_consent_at'})
                            <br>{{ $listing->{$field.'_consent_at'}->locale('id')->translatedFormat('d M Y') }}
                            <br>{{ $listing->{$field.'_consent_note'} }}
                        @endif
                        </dd></div>
                    @endforeach
                </dl>
            </x-card>
            <x-card class="admin-panel">
                <h2>Kelengkapan Data</h2>
                <ul class="a03-checks">
                    @foreach ($checks as $label => $valid)
                        <li><x-icon :name="$valid ? 'o-check-circle' : 'o-exclamation-circle'" class="size-5" aria-hidden="true" />
                            <span>{{ $label }}</span><span class="admin-muted">{{ $valid ? 'Lengkap' : 'Belum lengkap' }}</span></li>
                    @endforeach
                </ul>
            </x-card>
            <x-card class="admin-panel a03-timeline">
                <h2>Riwayat Pengajuan</h2>
                @forelse ($reviews as $entry)
                    <x-timeline-item :title="$entry->decision === 'approved' ? 'Disetujui' : 'Revisi diminta'"
                        :subtitle="$entry->created_at->locale('id')->translatedFormat('d M Y').' · '.$entry->reviewer->name"
                        :description="$entry->notes" :first="$loop->first" :last="$loop->last" />
                @empty
                    <p class="admin-muted">Belum ada keputusan pemeriksaan.</p>
                @endforelse
            </x-card>
        </div>
    </div>

    @if (! $confirmation)
        @error('decision') <p class="a02-notice" role="alert">{{ $message }}</p> @enderror
    @endif
    @if ($editable)
        <div class="a03-action-bar">
            <x-button label="Minta Revisi" class="btn-ghost" wire:click="confirm(true)" />
            <x-button label="Setujui Penawaran" class="a02-primary" wire:click="confirm(false)" />
        </div>
    @endif
    @if (! $record)
        <x-modal wire:model="confirmation" :title="$revision ? 'Minta Revisi' : 'Setujui Penawaran'" class="a03-modal" aria-label="Konfirmasi keputusan">
            <form wire:submit="decide" id="review-decision">
                <x-admin.textarea :label="$revision ? 'Alasan revisi' : 'Catatan persetujuan (opsional)'"
                    :aria-label="$revision ? 'Alasan revisi' : 'Catatan persetujuan (opsional)'" wire:model="notes" rows="4" maxlength="2000" :required="$revision" />
                @error('decision') <p class="a02-notice" role="alert">{{ $message }}</p> @enderror
            </form>
            <x-slot:actions>
                <x-button label="Batal" class="btn-ghost" @click="$wire.confirmation = false" />
                <x-button :label="$revision ? 'Kirim Revisi' : 'Ya, Setujui'" class="a02-primary" type="submit" form="review-decision" spinner="decide" />
            </x-slot:actions>
        </x-modal>
    @endif
</div>
