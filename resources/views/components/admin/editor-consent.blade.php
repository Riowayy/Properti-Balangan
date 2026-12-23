@props(['kind', 'label', 'description', 'selfConsent' => false])

<fieldset class="a04-section">
    <legend class="a04-legend">{{ $label }}</legend>
    <p class="admin-muted">{{ $description }}</p>
    <label class="a04-check">
        <input type="checkbox" wire:model="form.{{ $kind }}.allowed">
        {{ $selfConsent ? 'Saya memberikan persetujuan ini' : 'Pemilik telah memberikan persetujuan ini' }}
    </label>
    @error("form.$kind.allowed") <p class="a04-error" role="alert">{{ $message }}</p> @enderror
    @unless ($selfConsent)
    <div x-show="$wire.form.{{ $kind }}.allowed" x-cloak class="a04-two">
        <x-admin.input type="datetime-local" label="Waktu persetujuan (WITA)" wire:model="form.{{ $kind }}.at" />
        <x-admin.input label="Sumber persetujuan" placeholder="Contoh: Pesan WhatsApp pemilik" wire:model="form.{{ $kind }}.note" maxlength="1000" />
    </div>
    @endunless
</fieldset>
