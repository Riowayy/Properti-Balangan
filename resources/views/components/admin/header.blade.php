@props(['title'])

<header class="admin-header">
    <div class="admin-header-title">
        <x-button icon="o-view-columns" class="btn-ghost btn-square"
            aria-label="Buka atau tutup sidebar"
            x-bind:aria-expanded="desktop ? !collapsed : mobileOpen"
            x-bind:aria-controls="desktop ? 'admin-sidebar' : 'admin-drawer-panel'"
            @click="desktop ? collapsed = !collapsed : $dispatch('admin-drawer')" />
        <span>{{ $title }}</span>
    </div>
    <div class="admin-header-actions">
        <x-theme-toggle class="btn btn-ghost btn-circle admin-theme"
            x-init="$refs.sun.classList.remove('swap-on'); $refs.sun.classList.add('swap-off'); $refs.moon.classList.remove('swap-off'); $refs.moon.classList.add('swap-on'); $el.querySelector('input').setAttribute('aria-label', 'Tema gelap')"
            x-effect="$el.querySelector('input').checked = theme === 'dark'" />
        <div class="admin-account">
            <x-dropdown right>
                <x-slot:trigger class="admin-account-trigger" aria-label="Menu akun">
                    <x-avatar :placeholder="mb_strtoupper(mb_substr(auth()->user()->name, 0, 1))" class="admin-avatar" />
                    <span class="admin-account-name">
                        <strong>{{ auth()->user()->name }}</strong>
                        <small>Administrator</small>
                    </span>
                    <x-icon name="o-chevron-down" class="size-4" />
                </x-slot:trigger>
                <x-menu-item title="Pengaturan Profil" icon="o-cog-6-tooth" role="button" tabindex="0"
                    @click="document.getElementById('admin-profile').showModal()" @keydown.enter.prevent="$el.click()" @keydown.space.prevent="$el.click()" />
                <li><x-admin.logout /></li>
            </x-dropdown>
        </div>
    </div>
</header>
