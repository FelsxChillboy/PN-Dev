@props(['active' => false, 'href' => '#'])

@php
$classes = ($active ?? false)
    ? 'block px-3 py-2 text-sm font-medium text-blue-900 bg-blue-50 rounded-lg transition-colors'
    : 'block px-3 py-2 text-sm font-medium text-gray-600 hover:text-blue-900 hover:bg-gray-50 rounded-lg transition-colors';
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
