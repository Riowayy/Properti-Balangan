@props(['title'])

@php
    $navigation = [
        'home' => ['Beranda', (request()->routeIs('home') ? '' : route('home')).'#beranda'],
        'catalog.index' => ['Katalog', route('catalog.index')],
        'about' => ['Tentang Kami', route('about')],
        'guide' => ['Panduan', route('guide')],
        'region' => ['Wilayah', route('region')],
    ];
@endphp

<!doctype html>
<html lang="id" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | Properti Balangan</title>
        <script>
            const homeTheme = localStorage.getItem('mary-theme') === '"dark"' ? 'dark' : 'light';
            localStorage.setItem('mary-theme', JSON.stringify(homeTheme));
            localStorage.setItem('mary-class', JSON.stringify(homeTheme));
            document.documentElement.dataset.theme = homeTheme;
        </script>
        @fonts('plus-jakarta-sans')
        @vite('resources/js/app.js')
        {{ $head ?? '' }}
        @livewireStyles
    </head>
    <body class="home-page" id="beranda" x-data>
        <a href="#konten" class="home-skip">Lewati ke konten</a>

        <x-public.header :$navigation />

        <main id="konten">{{ $slot }}</main>

        <x-public.footer :$navigation />

        @livewireScripts
    </body>
</html>
