@php
    $navigation = ['Beranda' => '#beranda', 'Katalog' => '#properti', 'Tentang Kami' => '#tentang', 'Panduan' => '#panduan', 'Wilayah' => '#wilayah'];
    $categories = ['Rumah' => 'o-home', 'Kos' => 'o-building-office-2', 'Tanah' => 'o-map', 'Ruko' => 'o-building-storefront'];
    $districts = ['Awayan', 'Batu Mandi', 'Halong', 'Juai', 'Lampihong', 'Paringin', 'Paringin Selatan', 'Tebing Tinggi'];
    $periods = ['bulan' => 'Bulanan', 'tahun' => 'Tahunan'];
    $previews = [
        ['Rumah Minimalis Modern', 'Paringin', 'Rumah', '2.500.000', 'bulan', 'rumah-modern'],
        ['Rumah 2 Lantai', 'Paringin Selatan', 'Rumah', '30.000.000', 'tahun', 'rumah-dua-lantai'],
        ['Rumah Tipe 45', 'Batu Mandi', 'Rumah', '1.750.000', 'bulan', 'rumah-tipe-45'],
        ['Kos dengan Teras', 'Lampihong', 'Kos', '750.000', 'bulan', 'kos'],
        ['Tanah Tepi Jalan', 'Awayan', 'Tanah', '15.000.000', 'tahun', 'tanah'],
        ['Ruko Satu Lantai', 'Halong', 'Ruko', '24.000.000', 'tahun', 'ruko'],
    ];
@endphp

<!doctype html>
<html lang="id" data-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Properti Balangan | Beranda</title>
        @fonts('plus-jakarta-sans')
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body class="home-page" id="beranda" x-data="homePreview">
        <a href="#konten" class="home-skip">Lewati ke konten</a>

        <header class="home-header">
            <div class="home-container home-header-inner">
                <a href="#beranda" class="home-brand">
                    <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
                    <span>Properti<br>Balangan</span>
                </a>

                <nav class="home-desktop-nav" aria-label="Navigasi utama">
                    @foreach ($navigation as $label => $target)
                        <a href="{{ $target }}" @if ($loop->first) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>

                <div class="home-header-actions">
                    @auth('web')
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-button label="Keluar" icon="o-arrow-right-on-rectangle" type="submit" aria-label="Keluar" class="home-account" responsive />
                        </form>
                    @else
                        <x-button icon="o-user-circle" link="{{ route('login') }}" aria-label="Masuk" title="Masuk" class="home-account" />
                    @endauth
                    <x-button label="Mulai Cari" link="#cari" class="home-primary home-start" />
                    <details class="home-mobile-nav">
                        <summary aria-label="Menu navigasi"><x-icon name="o-bars-3" class="size-6" aria-hidden="true" /></summary>
                        <nav aria-label="Navigasi seluler">
                            @foreach ($navigation as $label => $target)
                                <a href="{{ $target }}" x-on:click="$el.closest('details').open = false" @if ($loop->first) aria-current="page" @endif>{{ $label }}</a>
                            @endforeach
                        </nav>
                    </details>
                </div>
            </div>
        </header>

        <main id="konten">
            <section class="home-hero" aria-labelledby="judul-beranda">
                <img src="{{ asset('images/beranda/hero.webp') }}" alt="" width="1800" height="600" fetchpriority="high" class="home-hero-photo">
                <div class="home-container home-hero-content">
                    <p class="home-hero-label">Properti sewaan di Kabupaten Balangan</p>
                    <h1 id="judul-beranda">Rumah Impian Anda<br class="home-hero-break"> di Balangan</h1>
                    <p>Jelajahi rumah, kos, tanah, dan ruko untuk kebutuhan tinggal atau usaha di Balangan, Kalimantan Selatan.</p>
                    <x-button label="Cari Sekarang" icon-right="o-arrow-right" link="#cari" class="home-primary home-hero-action" />
                </div>
            </section>

            <div class="home-container">
                <form id="cari" role="search" aria-label="Cari contoh properti" action="#properti" class="home-search" x-on:submit.prevent="search">
                    <div class="home-search-field home-keyword">
                        <x-icon name="o-magnifying-glass" class="size-5" aria-hidden="true" />
                        <label class="sr-only" for="kata-kunci">Kata kunci properti</label>
                        <input id="kata-kunci" name="q" type="search" placeholder="Cari properti..." x-model="keyword">
                    </div>

                    <div class="home-search-field">
                        <x-icon name="o-map-pin" class="size-6" aria-hidden="true" />
                        <div>
                            <label for="kecamatan">Kecamatan</label>
                            <select id="kecamatan" name="kecamatan" x-model="district">
                                <option value="">Semua Kecamatan</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district }}">{{ $district }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="home-search-field">
                        <x-icon name="o-home" class="size-6" aria-hidden="true" />
                        <div>
                            <label for="kategori">Kategori</label>
                            <select id="kategori" name="kategori" x-model="category">
                                <option value="">Semua Kategori</option>
                                @foreach ($categories as $category => $icon)
                                    <option value="{{ $category }}">{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="home-search-field">
                        <x-icon name="o-calendar-days" class="size-6" aria-hidden="true" />
                        <div>
                            <label for="periode">Periode</label>
                            <select id="periode" name="periode" x-model="period">
                                <option value="">Semua Periode</option>
                                @foreach ($periods as $period => $label)
                                    <option value="{{ $period }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <x-button label="Cari" type="submit" class="home-primary home-search-submit" />
                </form>

                <section class="home-section" aria-labelledby="judul-kategori">
                    <div class="home-section-heading">
                        <div>
                            <p class="home-section-label">Kategori Properti</p>
                            <h2 id="judul-kategori">Pilih Kategori yang Anda Butuhkan</h2>
                        </div>
                        <a href="#properti" class="home-text-link" x-on:click="reset()">Lihat Semua <x-icon name="o-arrow-right" class="size-4" aria-hidden="true" /></a>
                    </div>

                    <div class="home-categories">
                        @foreach ($categories as $category => $icon)
                            <button class="home-category" type="button" data-category="{{ $category }}" x-on:click="chooseCategory($el.dataset.category)" x-bind:aria-pressed="applied.category === $el.dataset.category">
                                <span><x-icon :name="$icon" class="size-8" aria-hidden="true" /></span>
                                {{ $category }}
                            </button>
                        @endforeach
                    </div>
                </section>

                <section id="properti" class="home-section home-listings" aria-labelledby="judul-properti">
                    <div class="home-section-heading">
                        <div>
                            <p class="home-section-label">Contoh Tampilan</p>
                            <h2 id="judul-properti" x-ref="catalogHeading" tabindex="-1">Pilihan Properti untuk Anda</h2>
                        </div>
                        <button type="button" class="home-text-link" x-on:click="reset()">Lihat Semua <x-icon name="o-arrow-right" class="size-4" aria-hidden="true" /></button>
                    </div>

                    <p class="sr-only" role="status" x-text="announcement"></p>
                    <div class="home-preview-grid" x-ref="cards">
                        @foreach ($previews as [$name, $district, $category, $price, $period, $image])
                            <article class="home-card"
                                data-name="{{ $name }}" data-district="{{ $district }}" data-category="{{ $category }}"
                                data-price="Rp {{ $price }}" data-period="{{ $period }}" data-image="{{ asset("images/beranda/$image.webp") }}"
                                x-show="matches($el.dataset)">
                                <div class="home-card-media">
                                    <img src="{{ asset("images/beranda/$image.webp") }}" alt="" width="550" height="463" loading="lazy">
                                    <span>{{ $category }}</span>
                                </div>
                                <div class="home-card-content">
                                    <h3>{{ $name }}</h3>
                                    <p class="home-card-location"><x-icon name="o-map-pin" class="size-3.5" aria-hidden="true" /> {{ $district }}, Balangan</p>
                                    <p class="home-card-price"><strong>Rp {{ $price }}</strong> <span>/{{ $period }}</span></p>
                                    <x-button label="Lihat Detail" icon-right="o-arrow-right" type="button" class="home-detail"
                                        aria-label="Lihat detail {{ $name }}" x-on:click="openPreview($el.closest('article').dataset)" />
                                </div>
                            </article>
                        @endforeach
                    </div>
                    <div class="home-empty" x-cloak x-show="empty">
                        <p>Contoh properti tidak ditemukan.</p>
                        <x-button label="Hapus Filter" type="button" class="home-primary" x-on:click="reset()" />
                    </div>
                </section>
            </div>
        </main>

        <footer class="home-footer">
            <div class="home-container home-footer-grid">
                <section id="tentang" aria-label="Tentang Properti Balangan">
                    <a href="#beranda" class="home-brand">
                        <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
                        <span>Properti<br>Balangan</span>
                    </a>
                    <p>Informasi properti sewaan<br>di Kabupaten Balangan.</p>
                </section>
                <section aria-labelledby="footer-navigasi">
                    <h2 id="footer-navigasi">Navigasi</h2>
                    <a href="#beranda">Beranda</a>
                    <a href="#properti">Katalog</a>
                    <a href="#tentang">Tentang Kami</a>
                </section>
                <section id="panduan" aria-labelledby="footer-panduan">
                    <h2 id="footer-panduan">Panduan</h2>
                    <p>Pilih kecamatan, kategori, atau periode untuk menyaring contoh properti.</p>
                    <a href="#cari">Ke Pencarian</a>
                </section>
                <section id="wilayah" aria-labelledby="footer-wilayah">
                    <h2 id="footer-wilayah">Wilayah</h2>
                    <p>Kabupaten Balangan<br>Kalimantan Selatan</p>
                </section>
            </div>
            <x-icon name="o-home-modern" class="home-footer-decoration" aria-hidden="true" />
        </footer>

        <dialog class="modal home-preview-dialog" x-ref="previewDialog" aria-labelledby="judul-preview">
            <div class="modal-box">
                <form method="dialog">
                    <x-button icon="o-x-mark" type="submit" class="btn-circle btn-ghost absolute top-2 right-2" aria-label="Tutup detail" />
                </form>
                <p class="home-section-label">Ilustrasi Properti</p>
                <h2 id="judul-preview" x-text="preview.name"></h2>
                <template x-if="preview.image">
                    <img x-bind:src="preview.image" alt="" width="550" height="463">
                </template>
                <p x-text="preview.district ? preview.district + ', Balangan' : ''"></p>
                <p class="home-card-price" x-text="preview.price ? preview.price + ' /' + preview.period : ''"></p>
            </div>
            <form method="dialog" class="modal-backdrop" aria-hidden="true"><button tabindex="-1"></button></form>
        </dialog>
        @livewireScripts
    </body>
</html>
