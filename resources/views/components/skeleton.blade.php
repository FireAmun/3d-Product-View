{{-- Loading Skeleton Component --}}
@props([
    'type' => 'line', // line, circle, card, image
    'width' => 'full',
    'height' => '4',
    'count' => 1,
])

@php
    $widthClasses = [
        'full' => 'w-full',
        '3/4' => 'w-3/4',
        '1/2' => 'w-1/2',
        '1/3' => 'w-1/3',
        '1/4' => 'w-1/4',
    ];

    $heightClasses = [
        '2' => 'h-2',
        '3' => 'h-3',
        '4' => 'h-4',
        '5' => 'h-5',
        '6' => 'h-6',
        '8' => 'h-8',
        '10' => 'h-10',
        '12' => 'h-12',
        '16' => 'h-16',
        '20' => 'h-20',
        '24' => 'h-24',
        '32' => 'h-32',
        '40' => 'h-40',
        '48' => 'h-48',
    ];

    $widthClass = $widthClasses[$width] ?? 'w-full';
    $heightClass = $heightClasses[$height] ?? 'h-4';
@endphp

@if($type === 'line')
    @for($i = 0; $i < $count; $i++)
        <div class="{{ $widthClass }} {{ $heightClass }} bg-zinc-700 rounded animate-pulse"></div>
    @endfor
@elseif($type === 'circle')
    <div class="{{ $widthClass }} {{ $heightClass }} bg-zinc-700 rounded-full animate-pulse"></div>
@elseif($type === 'card')
    <div class="bg-zinc-800/50 border border-zinc-700/50 rounded-xl p-6 animate-pulse">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 bg-zinc-700 rounded-lg"></div>
            <div class="w-16 h-4 bg-zinc-700 rounded"></div>
        </div>
        <div class="w-20 h-8 bg-zinc-700 rounded mb-2"></div>
        <div class="w-24 h-3 bg-zinc-700 rounded"></div>
    </div>
@elseif($type === 'image')
    <div class="aspect-square bg-zinc-700 rounded-xl animate-pulse flex items-center justify-center">
        <svg class="w-10 h-10 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
        </svg>
    </div>
@elseif($type === 'product-grid')
    <div class="bg-zinc-800/50 border border-zinc-700/50 rounded-xl overflow-hidden animate-pulse">
        <div class="aspect-square bg-zinc-700 flex items-center justify-center">
            <svg class="w-12 h-12 text-zinc-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <div class="p-4 space-y-3">
            <div class="w-3/4 h-5 bg-zinc-700 rounded"></div>
            <div class="flex items-center gap-2">
                <div class="w-16 h-4 bg-zinc-700 rounded-full"></div>
                <div class="w-12 h-4 bg-zinc-700 rounded"></div>
            </div>
        </div>
    </div>
@endif
