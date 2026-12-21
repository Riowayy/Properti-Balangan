@props(['navigation'])

<footer class="home-footer">
    <div class="home-container home-footer-grid">
        <section aria-label="Tentang Properti Balangan">
            <a wire:navigate href="{{ $navigation['home'][1] }}" class="home-brand">
                <span class="home-brand-mark"><x-icon name="s-home" class="size-7" aria-hidden="true" /></span>
                <span>Properti<br>Balangan</span>
            </a>
            <p>Platform promosi dan pencarian properti sewaan di Kabupaten Balangan.</p>
        </section>

        <nav aria-labelledby="footer-navigasi">
            <h2 id="footer-navigasi">Navigasi</h2>
            <ul>
                @foreach ($navigation as [$label, $target])
                    <li><a wire:navigate href="{{ $target }}">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <nav aria-labelledby="footer-kategori">
            <h2 id="footer-kategori">Kategori Properti</h2>
            <ul>
                @foreach (\App\Models\PropertyCategory::publicOptions()->pluck('name') as $category)
                    <li><a wire:navigate href="{{ route('catalog.index', ['category' => $category]) }}">{{ $category }}</a></li>
                @endforeach
            </ul>
        </nav>

        <section aria-labelledby="footer-wilayah">
            <h2 id="footer-wilayah">Wilayah</h2>
            <p class="home-footer-location">
                <x-icon name="o-map-pin" class="size-4 shrink-0" aria-hidden="true" />
                <span>Kabupaten Balangan,<br>Kalimantan Selatan</span>
            </p>
            <div class="home-footer-decoration" aria-hidden="true">
                <x-icon name="o-home" /><x-icon name="o-home-modern" />
            </div>
        </section>
    </div>

    <div class="home-footer-base">
        <p class="home-container home-footer-copyright">&copy; {{ now()->year }} Properti Balangan</p>
    </div>
</footer>
