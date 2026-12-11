{{-- Kepala tabel (tint). cols = nilai grid-template-columns. --}}
@props(['cols'])

<div style="grid-template-columns: {{ $cols }}"
     {{ $attributes->merge(['class' => 'grid items-center gap-4 border border-line bg-tint px-[13px] py-[9px] text-[13px] font-semibold leading-5 text-muted']) }}>
    {{ $slot }}
</div>
