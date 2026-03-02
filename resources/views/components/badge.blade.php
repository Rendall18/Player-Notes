@props(['variant' => 'gray', 'size' => 'xs'])

@php
    $variants = [
        'gray' => 'bg-gray-100 text-gray-700 border-gray-200',
        'indigo' => 'bg-indigo-100 text-indigo-700 border-indigo-200',
        'emerald' => 'bg-emerald-100 text-emerald-700 border-emerald-200',
        'amber' => 'bg-amber-100 text-amber-700 border-amber-200',
        'rose' => 'bg-rose-100 text-rose-700 border-rose-200',
        'purple' => 'bg-purple-100 text-purple-700 border-purple-200',
    ];

    $sizes = [
        'xs' => 'px-2 py-0.5 text-xs font-medium',
        'sm' => 'px-2.5 py-1 text-sm font-medium',
    ];

    $classes = "inline-flex items-center rounded-full border " . ($variants[$variant] ?? $variants['gray']) . " " . ($sizes[$size] ?? $sizes['xs']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>