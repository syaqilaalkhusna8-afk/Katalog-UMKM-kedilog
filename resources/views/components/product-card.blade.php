{{-- Produk / Kartu --}}
@props(['product'])

<div class="rounded-[14px] border border-line bg-white p-[11px] shadow-card">
    <x-product-photo :product="$product" class="h-28" />

    <p class="mt-3.5 text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
    <p class="mt-2 text-sm font-semibold leading-[21px] text-primary">{{ $product->rupiah() }}</p>
    <p class="mt-1.5 text-sm leading-[21px] text-muted">{{ $product->category->name }}</p>
    <p class="mt-1.5 text-sm leading-[21px] text-muted">{{ $product->stockLabel() }}</p>

    <x-button :href="route('catalog.show', $product)" :variant="$product->isAvailable() ? 'secondary' : 'muted'" class="mt-3.5">
        Lihat detail
    </x-button>
</div>
