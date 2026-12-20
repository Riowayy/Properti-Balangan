@props(['owner', 'large' => false])

@php
    $initials = \Illuminate\Support\Str::of($owner->name)->squish()->explode(' ')
        ->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('');
@endphp

<x-avatar :placeholder="$initials" :class="$large ? 'a05-avatar a05-avatar-large' : 'a05-avatar'" aria-hidden="true" />
