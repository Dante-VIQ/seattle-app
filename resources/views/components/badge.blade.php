@props(['status'])

@php
    $colors = [
        'pending'    => 'bg-yellow-100 text-yellow-800',
        'confirmed'  => 'bg-green-100 text-green-800',
        'in_progress'=> 'bg-blue-100 text-blue-800',
        'completed'  => 'bg-indigo-100 text-indigo-800',
        'cancelled'  => 'bg-red-100 text-red-800',
    ];
    $colorClass = $colors[$status] ?? 'bg-gray-100 text-gray-800';
@endphp

<span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $colorClass }}">
    {{ ucfirst(str_replace('_', ' ', $status)) }}
</span>