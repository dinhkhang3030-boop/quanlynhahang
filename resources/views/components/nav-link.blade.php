@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#D4AF37] text-sm font-bold leading-5 text-[#D4AF37] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#F7F2E8]/70 hover:text-[#F7F2E8] hover:border-[#D4AF37]/50 focus:outline-none focus:text-[#F7F2E8] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
