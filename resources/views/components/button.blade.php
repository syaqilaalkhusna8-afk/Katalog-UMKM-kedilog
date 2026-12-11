{{-- UI / Tombol: primary (Utama), secondary (Sekunder), muted/disabled (Nonaktif), danger (Bahaya) --}}
@props(['variant' => 'primary', 'href' => null, 'type' => 'submit'])

@php
    $styles = [
        'primary' => 'border-primary bg-primary text-white hover:border-dark hover:bg-dark',
        'secondary' => 'border-line bg-white text-primary hover:bg-tint',
        'danger' => 'border-danger bg-danger text-white hover:opacity-90',
        'muted' => 'border-disabled bg-disabled text-muted',
        'disabled' => 'cursor-not-allowed border-disabled bg-disabled text-muted',
    ];

    $class = 'inline-flex items-center justify-center whitespace-nowrap rounded-lg border px-[18px] py-2.5 text-sm font-semibold leading-[21px] transition '
        .($styles[$variant] ?? $styles['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</button>
@endif
