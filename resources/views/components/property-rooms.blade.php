@props(['bedrooms' => null, 'bathrooms' => null])

@if ($bedrooms !== null || $bathrooms !== null)
    <ul {{ $attributes->class(['property-rooms']) }} aria-label="Spesifikasi kamar">
        @if ($bedrooms !== null)
            <li data-room-count="bedrooms">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 18V7m18 11v-5a2 2 0 0 0-2-2H9v5M3 16h18M3 11h4a2 2 0 0 1 2 2" />
                </svg>
                <span><b>{{ $bedrooms }}</b> kamar tidur</span>
            </li>
        @endif
        @if ($bathrooms !== null)
            <li data-room-count="bathrooms">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 13h18v2a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4v-2Zm2 0V6a2 2 0 0 1 4 0v1m-2 0h4M7 19l-1 2m11-2 1 2" />
                </svg>
                <span><b>{{ $bathrooms }}</b> kamar mandi</span>
            </li>
        @endif
    </ul>
@endif
