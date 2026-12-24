@props([
    'src' => null,
    'alt' => '',
    'fallback' => 'images/placeholder.svg',
    'loading' => 'lazy',
    'class' => '',
])

@php
    $resolved = \App\Support\Media::url($src, $fallback);
    $fallbackUrl = asset($fallback);
@endphp

<img src="{{ $resolved }}" alt="{{ $alt }}" loading="{{ $loading }}" decoding="async"
    onerror="this.onerror=null;this.src='{{ $fallbackUrl }}';"
    {{ $attributes->merge(['class' => $class]) }}>
