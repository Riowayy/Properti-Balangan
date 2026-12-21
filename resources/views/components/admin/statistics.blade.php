@props(['stats', 'icons'])

<section {{ $attributes->class('admin-stat-grid') }}>
    @foreach ($stats as $label => $count)
        <x-stat :title="$label" :value="number_format($count, 0, ',', '.')" :icon="$icons[$loop->index]" class="admin-stat" />
    @endforeach
</section>
