@props([
    'href' => '#',
    'active' => false,
])

@php
    $baseClasses = 'rounded-md px-3 py-2 text-sm font-medium';
    $activeClasses = 'bg-gray-950/50 text-white';
    $inactiveClasses = 'text-gray-300 hover:bg-white/5 hover:text-white';

    $classes = $baseClasses . ' ' . ($active ? $activeClasses : $inactiveClasses);
@endphp

<a href="{{ $href }}"
   @if($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
