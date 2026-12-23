@props(['label', 'icon', 'description', 'tone', 'value'])

<div {{ $attributes->class(['owner-stat']) }} data-tone="{{ $tone }}">
    <dt>{{ $label }}</dt>
    <dd class="owner-stat-value">{{ number_format($value, 0, ',', '.') }}</dd>
    <dd class="owner-stat-description">{{ $description }}</dd>
    <x-icon :name="$icon" class="owner-stat-icon" aria-hidden="true" />
</div>
