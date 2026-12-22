@props(['status', 'localized' => false, 'class' => ''])

@php
    [$label, $tone] = match ($status?->value) {
        'draft' => [$localized ? 'Draf' : 'Draft', 'neutral'],
        'pending' => [$localized ? 'Menunggu Pemeriksaan' : 'Pending', 'waiting'],
        'revision_required' => [$localized ? 'Perlu Revisi' : 'Revisi', 'revision'],
        'published' => [$localized ? 'Dipublikasikan' : 'Published', 'live'],
        'available' => ['Tersedia', 'live'],
        'rented' => ['Tersewa', 'rented'],
        default => ['Belum ditetapkan', 'neutral'],
    };
@endphp

<x-badge :value="$label" class="a02-badge a02-badge-{{ $tone }} {{ $class }}" />
