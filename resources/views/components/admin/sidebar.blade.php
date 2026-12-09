@props(['mobile' => false])

<div class="admin-sidebar-inner" @if ($mobile) id="admin-drawer-panel" @endif>
    <div class="admin-brand">
        <span><x-icon name="o-home" class="size-6" /></span>
        <strong>Properti<br>Balangan</strong>
        @if ($mobile)
            <x-button icon="o-x-mark" class="btn-ghost btn-square" aria-label="Tutup sidebar" @click="close()" />
        @endif
    </div>
    <nav aria-label="Menu utama">
        <p class="admin-nav-label">Menu utama</p>
        <x-menu class="admin-menu">
            <x-menu-item title="Dashboard" icon="o-squares-2x2" :link="route('admin.dashboard')"
                :active="request()->routeIs('admin.dashboard')" :aria-current="request()->routeIs('admin.dashboard') ? 'page' : null"
                aria-label="Dashboard" no-wire-navigate />
            <x-menu-item title="Kelola Penawaran" icon="o-building-office-2" disabled aria-disabled="true" />
            <x-menu-item title="Pemeriksaan" icon="o-clipboard-document-check" disabled aria-disabled="true" />
            <x-menu-item title="Pemilik & Akun" icon="o-users" disabled aria-disabled="true" />
            <x-menu-item title="Kategori & Fasilitas" icon="o-squares-plus" disabled aria-disabled="true" />
        </x-menu>
    </nav>
    <nav class="admin-sidebar-footer" aria-label="Preferensi">
        <p class="admin-nav-label">Preferensi</p>
        <x-menu class="admin-menu">
            <x-menu-item title="Lihat Website" icon="o-globe-alt" :link="route('home')"
                class="admin-website" aria-label="Lihat Website" no-wire-navigate />
            <li>
                <x-button label="Pengaturan Profil" icon="o-cog-6-tooth" class="btn-ghost admin-profile"
                    aria-label="Pengaturan Profil"
                    @click="{{ $mobile ? 'close(); ' : '' }}document.getElementById('admin-profile').showModal()" />
            </li>
            <li class="admin-sidebar-logout"><x-admin.logout /></li>
        </x-menu>
    </nav>
</div>
