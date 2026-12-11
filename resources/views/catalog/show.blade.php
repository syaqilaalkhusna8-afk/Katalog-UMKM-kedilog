@extends('layouts.public')

@section('title', $product->name)

@section('content')
    <div class="px-2 lg:px-4">
        <x-button :href="route('catalog.index')" variant="secondary">&larr; Kembali ke katalog</x-button>

        <h1 class="mt-6 text-[28px] font-semibold leading-[42px] text-ink">Detail produk</h1>

        <div class="mt-6 grid gap-12 lg:grid-cols-[440px_minmax(0,1fr)]">
            <x-product-photo :product="$product" class="h-[330px]" />

            <div class="max-w-[620px]">
                <h2 class="text-xl font-semibold leading-7 text-ink">{{ $product->name }}</h2>
                <p class="mt-3 text-sm leading-[21px] text-muted">{{ $product->category->name }}</p>
                <p class="mt-3 text-base font-semibold leading-6 text-primary">{{ $product->rupiah() }}</p>

                <p class="mt-6 text-sm font-semibold leading-[21px] text-ink">Ketersediaan stok</p>
                <p class="mt-2 text-sm leading-[21px] text-muted">{{ $product->stockLabel() }}</p>

                @if ($product->description)
                    <p class="mt-5 text-sm leading-[22px] text-muted">{{ $product->description }}</p>
                @endif

                @if ($product->isAvailable())
                    <x-alert title="Produk tersedia" class="mt-6">
                        Pesan melalui WhatsApp untuk menanyakan jumlah dan pengiriman.
                    </x-alert>
                    <x-button :href="route('order.whatsapp', $product)" class="mt-6">Pesan via WhatsApp</x-button>
                @else
                    <x-alert type="danger" title="Stok habis" class="mt-6">
                        Produk ini belum bisa dipesan. Silakan kembali ke katalog.
                    </x-alert>
                    <x-button type="button" variant="disabled" disabled class="mt-6">Pemesanan tidak tersedia</x-button>
                @endif
            </div>
        </div>
    </div>
@endsection
