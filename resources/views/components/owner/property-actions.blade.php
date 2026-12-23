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
        @default
            <li><x-button class="btn-ghost" label="Ubah Penawaran" icon="o-pencil-square" :link="route('owner.properties.edit', $property)" /></li>
    @endswitch
</x-admin.action-dropdown>
