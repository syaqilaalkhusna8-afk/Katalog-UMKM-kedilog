{{-- Media / Produk: foto dari data produk, placeholder jika belum ada. Atur ukuran lewat class. --}}
@props(['product'])

<div {{ $attributes->merge(['class' => 'overflow-hidden rounded-[10px] bg-tint']) }}>
    @if ($product->photo)
        <img src="{{ asset('storage/'.$product->photo) }}" alt="{{ $product->name }}" class="h-full w-full object-cover">
    @else
        <div class="flex h-full w-full items-center justify-center text-[13px] text-muted">Belum ada foto</div>
    @endif
</div>
