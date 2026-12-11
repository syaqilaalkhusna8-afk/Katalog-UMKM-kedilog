@props(['label', 'name', 'rows' => 2])

<div {{ $attributes->only('class')->merge(['class' => 'space-y-2']) }}>
    <label for="{{ $name }}" class="block text-sm font-semibold leading-[21px] text-ink">{{ $label }}</label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}"
        {{ $attributes->except('class')->merge(['class' => 'block w-full rounded-lg border bg-white px-3 py-2.5 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary '.($errors->has($name) ? 'border-danger' : 'border-line')]) }}>{{ $slot }}</textarea>
    @error($name)
        <p class="text-[13px] text-danger">{{ $message }}</p>
    @enderror
</div>
