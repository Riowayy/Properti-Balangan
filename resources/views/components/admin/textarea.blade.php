@props(['label'])

<x-textarea :$label {{ $attributes->merge(['aria-label' => $label]) }} />
