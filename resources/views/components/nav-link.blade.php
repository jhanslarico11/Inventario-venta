@props(['active'])

@php
$classes = ($active ?? false)
    ? 'neon-active inline-flex items-center px-3 py-2 text-sm font-semibold transition duration-300'
    : 'text-gray-400 hover:text-cyan-400 inline-flex items-center px-3 py-2 text-sm font-medium transition duration-300';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
