@props(['title', 'subtitle', 'name', 'chart'])

@php
    $counts = $chart['data']['datasets'][0]['data'];
    $labels = $chart['data']['labels'];
    $total = array_sum($counts);
@endphp

<x-card class="admin-panel admin-chart-panel">
    <h2>{{ $title }}</h2>
    <p class="admin-muted">{{ $subtitle }}</p>
    <div @class(['admin-status-layout' => $name === 'status'])>
        <div class="admin-plot admin-plot-{{ $name }}" wire:ignore x-data="adminChart"
            data-chart="{{ $name }}" aria-hidden="true">
            <x-chart :id="$name" wire:model="charts.{{ $name }}" class="h-full" />
            @if ($name === 'status')
                <div @class(['admin-chart-center', 'admin-chart-empty-ring' => $total === 0])>
                    <strong>{{ number_format($total, 0, ',', '.') }}</strong>
                    <span>Penawaran</span>
                </div>
            @endif
        </div>
        <ul @class(['admin-legend' => $name === 'status', 'sr-only' => $name !== 'status']) aria-label="{{ $title }}">
            @foreach ($labels as $index => $label)
                <li><span>{{ $label }}</span><strong>{{ number_format($counts[$index], 0, ',', '.') }}</strong></li>
            @endforeach
        </ul>
    </div>
</x-card>
