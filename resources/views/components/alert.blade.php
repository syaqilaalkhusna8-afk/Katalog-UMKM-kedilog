{{-- UI / Pesan status (info) dan Pesan status bahaya (danger) --}}
@props(['type' => 'info', 'title' => null])

@php
    $colors = $type === 'danger' ? 'bg-danger-tint text-danger' : 'bg-tint text-primary';
@endphp

<div role="alert" {{ $attributes->merge(['class' => 'rounded-[10px] px-4 py-3 text-sm leading-[21px] '.$colors]) }}>
    @if ($title)
        <p class="font-semibold">{{ $title }}</p>
    @endif
    <div>{{ $slot }}</div>
</div>
