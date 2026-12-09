@props(['status'])

@php
    [$label, $tone] = match ($status?->value) {
        'draft' => ['Draft', 'neutral'],
        'pending' => ['Pending', 'waiting'],
        'revision_required' => ['Revisi', 'revision'],
        'published' => ['Published', 'live'],
        'available' => ['Tersedia', 'live'],
        'rented' => ['Tersewa', 'rented'],
        default => ['Belum ditetapkan', 'neutral'],
    };
@endphp

<x-badge :value="$label" class="a02-badge a02-badge-{{ $tone }}" />
