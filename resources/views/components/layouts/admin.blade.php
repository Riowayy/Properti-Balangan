@props(['title'])

<!doctype html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | Properti Balangan</title>
    <script>
        (() => {
            const theme = localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
            localStorage.setItem('mary-theme', JSON.stringify(theme));
            localStorage.setItem('mary-class', JSON.stringify(theme));
            document.documentElement.dataset.theme = theme;
        })();
    </script>
    @fonts('plus-jakarta-sans')
    @vite(['resources/js/app.js', 'resources/css/admin.css'])
    {{ $head ?? '' }}
    @if (request()->routeIs('admin.dashboard'))
        @vite('resources/js/admin-dashboard.js')
    @endif
    @livewireStyles
</head>
<body class="admin-page"
    x-data="{ collapsed: $persist(false).as('admin-sidebar-collapsed'), mobileOpen: false, desktop: matchMedia('(min-width: 64rem)').matches }"
    @resize.window="desktop = matchMedia('(min-width: 64rem)').matches">
    <a href="#konten-admin" class="home-skip">Lewati ke konten</a>
    <div class="admin-shell" :class="{ 'admin-collapsed': collapsed }">
        <aside class="admin-sidebar" id="admin-sidebar">
            <x-admin.sidebar />
        </aside>
        <div class="admin-workspace">
            <x-admin.header :$title />
            <main class="admin-content" id="konten-admin">{{ $slot }}</main>
        </div>
    </div>
    <div class="admin-mobile">
        <x-drawer id="admin-drawer" class="admin-drawer-panel" close-on-escape
            @admin-drawer.window="open = true"
            @resize.window="if (matchMedia('(min-width: 64rem)').matches && open) close()"
            @open="mobileOpen = true" @close="mobileOpen = false">
            <x-admin.sidebar mobile />
        </x-drawer>
    </div>
    <x-modal id="admin-profile" title="Pengaturan Profil" aria-label="Pengaturan Profil" without-trap-focus>
        <dl class="admin-details">
            <div><dt>Nama</dt><dd>{{ auth()->user()->name }}</dd></div>
            <div><dt>Email</dt><dd>{{ auth()->user()->email }}</dd></div>
            <div><dt>Peran</dt><dd>Administrator</dd></div>
        </dl>
    </x-modal>
    @livewireScripts
</body>
</html>
