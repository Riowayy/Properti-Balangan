@props(['navigation'])

@php
    $active = request()->routeIs('catalog.*') ? 'catalog.index' : request()->route()?->getName();
    $searchLink = request()->routeIs('home', 'catalog.index')
        ? '#cari'
        : route('catalog.index', request()->routeIs('catalog.show') ? request()->query() : []).'#cari';
@endphp

<header class="home-header">
    <div class="home-container home-header-inner">
        <a wire:navigate href="{{ $navigation['home'][1] }}" class="home-brand">
            <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
            <span>Properti<br>Balangan</span>
        </a>

        <nav class="home-desktop-nav" aria-label="Navigasi utama">
            @foreach ($navigation as $routeName => [$label, $target])
                <a wire:navigate href="{{ $target }}" @if ($routeName === $active) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>

        <div class="home-header-actions">
            <x-theme-toggle class="btn btn-ghost btn-circle home-theme"
                x-init="$refs.sun.classList.replace('swap-off', 'swap-on'); $refs.moon.classList.replace('swap-on', 'swap-off'); $el.querySelector('input').setAttribute('aria-label', 'Tema gelap')"
                x-effect="$el.querySelector('input').checked = theme === 'dark'" />
            <x-button wire:navigate label="Mulai Cari" :link="$searchLink" class="home-primary home-start" />
            <details class="home-mobile-nav">
                <summary aria-label="Menu navigasi"><x-icon name="o-bars-3" class="size-6" aria-hidden="true" /></summary>
                <nav aria-label="Navigasi seluler">
                    @foreach ($navigation as $routeName => [$label, $target])
                        <a wire:navigate href="{{ $target }}" x-on:click="$el.closest('details').open = false" @if ($routeName === $active) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
            </details>
        </div>
    </div>
</header>
