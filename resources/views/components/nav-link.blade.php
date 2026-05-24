@props(['active' => false, 'href' => '#'])

@php
$classes = ($active ?? false)
    ? 'inline-flex items-center px-3 py-2 text-sm font-medium text-blue-900 border-b-2 border-blue-900 transition-colors'
    : 'inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-900 hover:border-b-2 hover:border-blue-300 transition-colors';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
