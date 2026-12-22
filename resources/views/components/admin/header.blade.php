@props(['title', 'ownerWorkspace' => false])

<header class="admin-header">
    <div class="admin-header-title">
        <x-button icon="o-bars-3" class="btn-ghost btn-square admin-mobile-toggle"
            aria-label="Buka menu" x-bind:aria-expanded="mobileOpen" aria-controls="admin-drawer-panel"
            @click="$dispatch('admin-drawer')" />
        @if ($ownerWorkspace)
            <x-button icon="o-bars-3" class="btn-ghost btn-square hidden lg:inline-flex"
                aria-controls="admin-sidebar-menu" x-bind:aria-expanded="!collapsed"
                x-bind:aria-label="collapsed ? 'Buka sidebar' : 'Ringkas sidebar'" @click="collapsed = !collapsed" />
        @endif
        <span>{{ $title }}</span>
    </div>
    <div class="admin-header-actions">
        <x-theme-toggle class="btn btn-ghost btn-circle admin-theme"
            x-init="$refs.sun.classList.remove('swap-on'); $refs.sun.classList.add('swap-off'); $refs.moon.classList.remove('swap-off'); $refs.moon.classList.add('swap-on'); $el.querySelector('input').setAttribute('aria-label', 'Tema gelap')"
            x-effect="$el.querySelector('input').checked = theme === 'dark'" />
        <div class="admin-account">
            <x-admin.action-dropdown>
                <x-slot:trigger class="admin-account-trigger" aria-label="Menu akun">
                    <x-avatar :placeholder="mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))" class="admin-avatar" />
                    <span class="admin-account-name">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>{{ $ownerWorkspace ? 'Pemilik' : 'Administrator' }}</small>
                    </span>
                    <x-icon name="o-chevron-down" class="size-4" />
                </x-slot:trigger>
                <li><x-button class="btn-ghost" label="Pengaturan Profil" icon="o-cog-6-tooth"
                    @click="document.getElementById('admin-profile').showModal()" /></li>
                <li><x-admin.logout /></li>
            </x-admin.action-dropdown>
        </div>
    </div>
</header>
