@props(['owner'])

@php
    $status = $owner->accountStatus();
    $tone = match ($status) {
        'active' => 'live',
        'inactive' => 'revision',
        default => 'neutral',
    };
@endphp

<x-badge class="a02-badge a02-badge-{{ $tone }}">
    <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ \App\Livewire\Admin\OwnerIndex::STATUSES[$status] }}
</x-badge>
