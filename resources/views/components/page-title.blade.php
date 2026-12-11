@props(['title', 'subtitle' => null])

<div class="mb-6">
    <h1 class="text-[28px] font-semibold leading-[42px] text-ink">{{ $title }}</h1>
    @if ($subtitle)
        <p class="mt-1 text-sm leading-[21px] text-muted">{{ $subtitle }}</p>
    @endif
</div>
