@props(['href' => null, 'type' => 'button', 'variant' => 'primary'])

@php
    $styles = match ($variant) {
        'secondary' => 'border border-slate-300 bg-white text-sea-navy hover:bg-slate-100',
        default => 'bg-sea-ocean text-white hover:bg-sea-navy',
    };
    $classes = 'inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sea-ocean '.$styles;
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>{{ $slot }}</button>
@endif
