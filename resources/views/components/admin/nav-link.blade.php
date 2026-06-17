@props(['active', 'disabled' => false])

@php
    $classes = 'flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-colors ';
    if ($active) {
        $classes .= 'bg-blue-50 text-blue-700 ';
    } elseif ($disabled) {
        $classes .= 'text-gray-400 cursor-not-allowed ';
    } else {
        $classes .= 'text-gray-700 hover:bg-gray-100 hover:text-gray-900 ';
    }
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}
   @if($disabled) tabindex="-1" aria-disabled="true" @endif
>
    {{ $slot }}
</a>