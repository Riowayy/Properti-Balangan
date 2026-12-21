@props(['name' => 'password', 'label'])

<div class="auth-password" x-data="{ visible: false }">
    <label for="auth-{{ $name }}" class="mb-2 block text-[.9375rem] font-semibold">{{ $label }}</label>
    <div class="input w-full pe-1">
        <x-icon name="o-lock-closed" class="size-5 shrink-0" aria-hidden="true" />
        <input id="auth-{{ $name }}" name="{{ $name }}" type="password" x-bind:type="visible ? 'text' : 'password'"
            {{ $attributes->class('min-w-0 grow') }}>
        <x-button type="button" class="btn-ghost btn-square size-11 shrink-0"
            aria-label="Tampilkan {{ mb_strtolower($label) }}" aria-controls="auth-{{ $name }}"
            x-bind:aria-pressed="visible" x-on:click="visible = !visible">
            <x-icon name="o-eye" class="size-5" x-show="!visible" aria-hidden="true" />
            <x-icon name="o-eye-slash" class="size-5" x-show="visible" style="display: none" aria-hidden="true" />
        </x-button>
    </div>
</div>
