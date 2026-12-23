@props(['label', 'icon', 'description', 'tone', 'value', 'filter' => null, 'active' => false])

@php
    [$tag, $term, $definition] = $filter === null ? ['div', 'dt', 'dd'] : ['button', 'span', 'span'];
@endphp

<{{ $tag }} {{ $attributes->class(['owner-stat']) }} data-tone="{{ $tone }}"
    @if ($filter !== null)
        type="button" aria-label="{{ $label }} ({{ number_format($value, 0, ',', '.') }})"
        aria-pressed="{{ $active ? 'true' : 'false' }}" wire:click="selectStatus('{{ $filter }}')"
    @endif>
    <{{ $term }} class="owner-stat-label">{{ $label }}</{{ $term }}>
    <{{ $definition }} class="owner-stat-value">{{ number_format($value, 0, ',', '.') }}</{{ $definition }}>
    <{{ $definition }} class="owner-stat-description">{{ $description }}</{{ $definition }}>
    <x-icon :name="$icon" class="owner-stat-icon" aria-hidden="true" />
</{{ $tag }}>
