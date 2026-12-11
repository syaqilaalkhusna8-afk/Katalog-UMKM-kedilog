@props(['label', 'name', 'required' => false])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $name }}" class="block text-sm font-semibold leading-[21px] text-ink">{{ $label }}@if ($required) *@endif</label>
    <select id="{{ $name }}" name="{{ $name }}"
        {{ $attributes->except('class')->merge(['class' => 'block h-11 w-full rounded-lg border bg-white px-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary '.($errors->has($name) ? 'border-danger' : 'border-line')]) }}>
        {{ $slot }}
    </select>
    @error($name)
        <p class="text-[13px] text-danger">{{ $message }}</p>
    @enderror
</div>
