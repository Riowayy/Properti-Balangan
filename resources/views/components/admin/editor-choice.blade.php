@props(['type' => 'radio', 'value', 'label', 'icon', 'name' => null])

<label class="a04-choice">
    <x-icon :name="$icon" class="size-5 shrink-0" aria-hidden="true" />
    <span>{{ $label }}</span>
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $value }}" {{ $attributes }}>
</label>
