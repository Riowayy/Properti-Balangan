@props(['property'])

@if ($property->rental_price !== null)
    <strong>Rp{{ number_format($property->rental_price, 0, ',', '.') }}</strong>
    @if ($property->rental_period !== null)
        <span class="admin-muted">/ {{ $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun' }}</span>
    @endif
@else
    <span class="admin-muted">—</span>
@endif
