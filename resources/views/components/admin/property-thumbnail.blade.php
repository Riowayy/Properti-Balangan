@props(['property', 'large' => false])

@if ($property->primaryImage)
    <img src="{{ route('admin.properties.photo', [$property, $property->primaryImage]) }}"
        alt="{{ $large ? 'Foto utama '.$property->title : '' }}" loading="lazy"
        @class(['a02-thumbnail', 'a02-thumbnail-large' => $large])>
@else
    <span @class(['a02-thumbnail a02-placeholder', 'a02-thumbnail-large' => $large])
        @if ($large) role="img" aria-label="Belum ada foto" @else aria-hidden="true" @endif>
        <x-icon name="o-photo" class="size-5" />
    </span>
@endif
