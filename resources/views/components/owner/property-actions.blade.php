@props(['property'])

<x-admin.action-dropdown>
    <x-slot:trigger class="btn btn-ghost btn-square o02-menu-trigger"
        :aria-label="'Aksi '.($property->title ?? 'Draf tanpa judul')">
        <x-icon name="o-ellipsis-vertical" class="size-5" />
    </x-slot:trigger>
    <li><x-button class="btn-ghost" label="Lihat Detail" icon="o-eye" wire:click="inspect({{ $property->id }})" /></li>
    @switch($property->publication_status)
        @case(\App\Enums\PublicationStatus::Pending)
            <li><x-button class="btn-ghost" label="Terkunci saat diperiksa" icon="o-lock-closed" disabled /></li>
            @break
        @case(\App\Enums\PublicationStatus::Published)
            <li><x-button class="btn-ghost" label="Ajukan Perubahan" icon="o-pencil-square" disabled /></li>
            @break
        @default
            <li><x-button class="btn-ghost" label="Edit Penawaran" icon="o-pencil-square" disabled /></li>
    @endswitch
</x-admin.action-dropdown>
