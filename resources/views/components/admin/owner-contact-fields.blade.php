@props(['account' => false])

<x-input label="Nama lengkap" wire:model="name" maxlength="150" required />
<x-input label="Nomor WhatsApp" wire:model="whatsapp_number" type="tel" inputmode="tel" maxlength="15"
    hint="Gunakan digit internasional, misalnya 628123456789." required />
<x-input :label="$account ? 'Email akun' : 'Email (opsional)'" wire:model="email" type="email" maxlength="255" :required="$account" />
