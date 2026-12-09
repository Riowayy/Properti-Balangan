@props(['property'])

<strong>Rp{{ number_format($property->rental_price, 0, ',', '.') }}</strong>
<span class="admin-muted">/ {{ $property->rental_period === \App\Enums\RentalPeriod::Monthly ? 'bulan' : 'tahun' }}</span>
