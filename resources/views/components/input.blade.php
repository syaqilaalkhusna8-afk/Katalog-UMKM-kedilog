{{-- UI / Isian. Atribut class dipakai pembungkus, atribut lain (value, min, dll.) dipakai input. --}}
@props(['label', 'name', 'type' => 'text', 'required' => false])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $name }}" class="block text-sm font-semibold leading-[21px] text-ink">{{ $label }}@if ($required) *@endif</label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
        {{ $attributes->except('class')->merge(['class' => 'block h-11 w-full rounded-lg border bg-white px-3 text-sm text-ink placeholder:text-muted focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary read-only:bg-canvas read-only:text-muted '.($errors->has($name) ? 'border-danger' : 'border-line')]) }}>
    @error($name)
        <p class="text-[13px] text-danger">{{ $message }}</p>
    @enderror
</div>
