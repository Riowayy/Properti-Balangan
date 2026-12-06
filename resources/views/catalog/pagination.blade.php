@if ($paginator->hasPages())
    <nav class="catalog-pagination" aria-label="Halaman katalog">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true"><x-icon name="o-chevron-left" aria-hidden="true" /><span class="sr-only">Sebelumnya</span></span>
        @else
            <a wire:navigate href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya"><x-icon name="o-chevron-left" aria-hidden="true" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span aria-hidden="true">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span aria-current="page" aria-label="Halaman {{ $page }}">{{ $page }}</span>
                    @else
                        <a wire:navigate href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a wire:navigate href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya"><x-icon name="o-chevron-right" aria-hidden="true" /></a>
        @else
            <span aria-disabled="true"><x-icon name="o-chevron-right" aria-hidden="true" /><span class="sr-only">Berikutnya</span></span>
        @endif
    </nav>
@endif
