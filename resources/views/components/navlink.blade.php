{{-- resources/views/components/navlink.blade.php --}}
@props(['active' => false])

@php
$classes = ($active ?? false)
            ? 'relative inline-flex items-center px-4 py-2.5 text-sm font-semibold text-gray-900 bg-white shadow-sm rounded-lg'
            : 'relative inline-flex items-center px-4 py-2.5 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}
   aria-current="{{ $active ? 'page' : false }}">

    {{ $slot }}

    @if($active)
        <span class="absolute -bottom-2 left-1/2 transform -translate-x-1/2 w-8 h-0.5 bg-blue-600 rounded-full"></span>
    @endif
</a>
