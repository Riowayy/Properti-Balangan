@props(['label' => null])

<x-input :$label {{ $attributes->merge(['aria-label' => $label]) }} />
