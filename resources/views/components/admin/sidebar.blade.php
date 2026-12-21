@props(['mobile' => false])

@php
    $tooltipBinding = $mobile ? 'null' : "collapsed && 'tooltip tooltip-right'";
@endphp

<div class="admin-sidebar-inner" @if ($mobile) id="admin-drawer-panel" @endif>
    <div class="admin-brand">
        <span class="admin-brand-mark"><x-icon name="o-home" class="size-6" /></span>
        <strong>Properti<br>Balangan</strong>
        @if ($mobile)
            <x-button icon="o-x-mark" class="btn-ghost btn-square" aria-label="Tutup sidebar" @click="close()" />
        @else
            <x-button class="btn-ghost btn-square admin-sidebar-toggle tooltip tooltip-right"
                aria-controls="admin-sidebar-menu" x-bind:aria-expanded="!collapsed"
                x-bind:aria-label="collapsed ? 'Buka sidebar' : 'Ringkas sidebar'"
                x-bind:data-tip="collapsed ? 'Buka sidebar' : 'Ringkas sidebar'" @click="collapsed = !collapsed">
                <x-icon name="o-view-columns" class="admin-collapse-icon size-5" />
                <x-icon name="o-bars-3" class="admin-expand-icon size-5" />
            </x-button>
        @endif
    </div>
    <nav @unless ($mobile) id="admin-sidebar-menu" @endunless aria-label="Menu utama">
        <p class="admin-nav-label">Menu utama</p>
        <x-menu class="admin-menu">
            @foreach ([
                ['Dashboard', 'o-squares-2x2', 'admin.dashboard'],
                ['Kelola Penawaran', 'o-building-office-2', 'admin.properties.index'],
                ['Pemeriksaan', 'o-clipboard-document-check', 'admin.reviews.index'],
                ['Kelola Pemilik', 'o-users', 'admin.owners.index'],
                ['Kategori & Fasilitas', 'o-squares-plus', 'admin.master-data.index'],
            ] as [$label, $icon, $route])
                @php
                    $available = $route && Route::has($route);
                    $active = $available && request()->routeIs(match ($route) {
                        'admin.reviews.index' => 'admin.reviews.*',
                        'admin.properties.index' => 'admin.properties.*',
                        'admin.owners.index' => 'admin.owners.*',
                        default => $route,
                    });
                @endphp
                <x-menu-item :title="$label" :icon="$icon" :link="$available ? route($route) : null"
                    :active="$active" :aria-current="$active ? 'page' : null" :disabled="! $available"
                    :aria-disabled="$available ? null : 'true'" :aria-label="$label" :data-tip="$label"
                    x-bind:class="{{ $tooltipBinding }}" @click="{{ $mobile && $available ? 'close()' : '' }}" />
            @endforeach
        </x-menu>
    </nav>
    <div class="admin-sidebar-footer">
        <x-menu class="admin-menu">
            <x-menu-item title="Lihat Website" icon="o-globe-alt" :link="route('home')"
                class="admin-website" aria-label="Lihat Website" data-tip="Lihat Website"
                x-bind:class="{{ $tooltipBinding }}" no-wire-navigate />
        </x-menu>
    </div>
</div>
