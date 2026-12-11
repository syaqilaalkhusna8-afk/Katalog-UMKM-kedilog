@props(['cols'])

<div style="grid-template-columns: {{ $cols }}"
     {{ $attributes->merge(['class' => '-mt-px grid items-center gap-4 border border-line bg-white px-[13px] py-4']) }}>
    {{ $slot }}
</div>
