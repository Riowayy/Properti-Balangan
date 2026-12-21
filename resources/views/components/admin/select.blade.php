@props(['label' => null, 'placeholder' => null, 'options', 'searchable' => false, 'required' => false, 'disabled' => false, 'preferBelow' => false])

@php
    $model = $attributes->wire('model')->value();
    $name = $attributes->get('aria-label', $label);
    $invalid = $errors->has($model);
@endphp

<div class="fieldset py-0 admin-select-field" x-data="adminSelect($wire, @js($model))" x-id="['admin-select', 'admin-options', 'admin-value', 'admin-error']"
    @keydown="keys($event)" @focusout="if (open && $event.relatedTarget && !$el.contains($event.relatedTarget)) close()">
    @if ($label)
        <label class="fieldset-legend mb-0.5" :for="$id('admin-select')">
            {{ $label }} @if ($required)<span class="text-error" aria-hidden="true">*</span>@endif
        </label>
    @endif
    <select x-ref="select" x-bind:id="enhanced ? null : $id('admin-select')" x-bind:hidden="enhanced"
        class="select w-full" @disabled($disabled) @required($required) x-bind:required="{{ $required ? '!enhanced' : 'false' }}"
        {{ $attributes->except('aria-label') }} aria-label="{{ $name }}" @if ($invalid) aria-invalid="true" @endif>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $option)
            <option value="{{ data_get($option, 'id') }}" @disabled(data_get($option, 'disabled'))>{{ data_get($option, 'name') }}</option>
        @endforeach
    </select>
    <button type="button" x-ref="trigger" x-cloak x-show="enhanced" :id="$id('admin-select')"
        class="admin-select-trigger" aria-label="{{ $name }}" aria-haspopup="listbox"
        :aria-controls="$id('admin-options')" :aria-expanded="open" :data-selected="!!value"
        :aria-describedby="$id('admin-value') + (@js($invalid) ? ' ' + $id('admin-error') : '')"
        @disabled($disabled) @if ($invalid) aria-invalid="true" @endif @click="toggle()">
        <span :id="$id('admin-value')" x-text="selection || @js($placeholder ?? $name)"></span>
        <x-icon name="o-chevron-down" class="size-4" aria-hidden="true" />
    </button>
    <div popover="auto" wire:ignore.self x-ref="menu" class="admin-popover admin-select-menu" @if ($preferBelow) data-prefer-below @endif @toggle="syncPopup()">
        @if ($searchable)
            <input type="search" x-ref="search" class="admin-select-search" placeholder="Cari pilihan"
                aria-label="Cari {{ strtolower($name) }}" role="combobox" aria-autocomplete="list"
                :aria-controls="$id('admin-options')" :aria-expanded="open"
                :aria-activedescendant="active < 0 ? null : $id('admin-options') + '-' + active"
                :value="query" @input="search($event.target.value)" />
        @endif
        <ul x-ref="list" :id="$id('admin-options')" role="listbox" aria-label="{{ $name }}" tabindex="-1"
            :aria-activedescendant="active < 0 ? null : $id('admin-options') + '-' + active">
            <template x-for="(option, index) in open ? matches : []" :key="option.value">
                <li role="option" :id="$id('admin-options') + '-' + index" :aria-selected="option.value === value"
                    :aria-disabled="option.disabled" :data-active="index === active"
                    @pointermove="if (!option.disabled) active = index" @mousedown.prevent @click="choose(option)" x-text="option.label"></li>
            </template>
        </ul>
        <p x-show="!matches.length" class="admin-select-empty" role="status">Tidak ada pilihan yang cocok.</p>
    </div>
    @error($model)<p class="text-error" :id="$id('admin-error')">{{ $message }}</p>@enderror
</div>
