<x-layouts.public :title="$property->title">
    <article class="catalog-container catalog-detail-page">
        <a class="home-text-link" href="{{ route('catalog.index') }}"><x-icon name="o-arrow-left" aria-hidden="true" /> Kembali ke katalog</a>
        <header>
            <h1>{{ $property->title }}</h1>
            <p>{{ $property->category->name }} · {{ $property->village->name }}, {{ $property->village->district->name }}, Balangan</p>
        </header>

        @if ($property->images->isNotEmpty())
            <div class="catalog-detail-photos">
                @foreach ($property->images as $photo)
                    <img src="{{ route('catalog.photo', [$property, $photo]) }}"
                        alt="Foto {{ $loop->iteration }} {{ $property->title }}" width="800" height="480" loading="lazy">
                @endforeach
            </div>
        @endif

        <div class="catalog-detail-info">
            <p class="catalog-card-status">Tersedia</p>
            <p class="catalog-detail-price">Rp{{ number_format($property->rental_price, 0, ',', '.') }}
                / {{ $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun' }}</p>
            <p>{{ $property->address }}</p>
            <p class="whitespace-pre-line">{{ $property->description }}</p>
            @if ($property->payment_terms)
                <p>{{ $property->payment_terms }}</p>
            @endif
            @if ($property->facilities->isNotEmpty())
                <p>{{ $property->facilities->pluck('name')->join(', ') }}</p>
            @endif
            <x-button label="Hubungi via WhatsApp" :link="route('catalog.contact', $property)" class="home-primary" icon="o-chat-bubble-oval-left" />
        </div>
    </article>
</x-layouts.public>
