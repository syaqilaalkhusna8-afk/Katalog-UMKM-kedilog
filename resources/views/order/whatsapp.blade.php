@extends('layouts.public')

@section('title', 'Pemesanan WhatsApp')

@section('content')
    <div class="px-2 lg:px-4">
        <x-button :href="route('catalog.show', $product)" variant="secondary">&larr; Kembali ke detail</x-button>

        <h1 class="mt-6 text-[28px] font-semibold leading-[42px] text-ink">Lanjutkan pemesanan di WhatsApp</h1>

        <div class="mt-6 grid gap-8 lg:grid-cols-[460px_minmax(0,1fr)]">
            {{-- Ringkasan produk pesanan --}}
            <div class="rounded-xl border border-line bg-white p-6">
                <div class="flex gap-6">
                    <x-product-photo :product="$product" class="h-28 w-40 shrink-0" />
                    <div class="min-w-0">
                        <p class="text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
                        <p class="mt-3 text-sm font-semibold leading-[21px] text-primary">{{ $product->rupiah() }}</p>
                        <p class="mt-3 text-sm leading-[21px] text-muted">{{ $product->stockLabel() }}</p>
                    </div>
                </div>

                <p class="mt-10 text-sm leading-6 text-muted">
                    Penjual: Admin UMKM<br>
                    Harga dan ketersediaan dikonfirmasi penjual.
                </p>
            </div>

            {{-- Pratinjau pesan WhatsApp --}}
            <div class="rounded-xl border border-line bg-white p-6">
                <h2 class="text-xl font-semibold leading-[27px] text-ink">Pesan yang disiapkan</h2>

                <p class="mt-6 text-sm leading-6 text-muted">Halo, saya ingin memesan produk berikut:</p>
                <p class="mt-3 text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
                <p class="mt-5 text-sm leading-6 text-muted">Apakah masih tersedia? Saya ingin menanyakan jumlah dan pengiriman.</p>

                @if ($waUrl)
                    <x-button :href="$waUrl" target="_blank" rel="noopener" class="mt-8">Buka WhatsApp</x-button>
                @else
                    <x-alert type="danger" title="Nomor WhatsApp belum diatur" class="mt-8">
                        Isi WHATSAPP_NUMBER di file .env, contoh 6281234567890.
                    </x-alert>
                @endif
            </div>
        </div>

        <p class="mt-8 text-sm leading-[21px] text-muted">
            Pemesanan berlanjut di aplikasi WhatsApp. Website tidak menyimpan keranjang atau pembayaran.
        </p>
    </div>
@endsection
