<x-mail::message>
# Halo, {{ $account->name }}

@if ($reset)
Admin Properti Balangan mengirimkan tautan untuk mengatur ulang kata sandi akun pemilik Anda.
@else
Admin Properti Balangan telah menyiapkan akun pemilik Anda. Atur kata sandi untuk masuk dengan email berikut.
@endif

**Email akun** {{ $account->email }}

<x-mail::button :url="$url">
Atur Kata Sandi
</x-mail::button>

Tautan berlaku selama {{ $minutes }} menit dan hanya dapat dipakai sekali. Hubungi admin Properti Balangan jika Anda tidak mengharapkan email ini.
</x-mail::message>
