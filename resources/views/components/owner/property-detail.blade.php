@props(['detail', 'revision'])

<x-modal title="Detail Penawaran" aria-label="Detail Penawaran" wire:model="detailOpen">
        @if ($detail)
            <div class="grid gap-3">
                @if ($detail->primaryImage)
                    <x-admin.property-thumbnail :property="$detail" photo-route="owner.properties.photo" large />
                @endif
                <h3 class="text-lg font-bold">{{ $detail->title ?? 'Draf tanpa judul' }}</h3>
                <dl class="admin-details">
                    @if ($detail->category)
                        <div><dt>Kategori</dt><dd>{{ $detail->category->name }}</dd></div>
                    @endif
                    <div><dt>Lokasi</dt><dd>{{ $detail->village?->name ?? '—' }}@if ($detail->village?->district), {{ $detail->village->district->name }}@endif</dd></div>
                    @if ($detail->address)
                        <div><dt>Alamat</dt><dd>{{ $detail->address }}</dd></div>
                    @endif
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
