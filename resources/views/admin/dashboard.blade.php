@extends('layouts.admin')

@section('title', 'Dashboard admin')

@section('content')
    <x-page-title title="Dashboard admin" subtitle="Ringkasan katalog dan penjualan UMKM" />

    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Produk', $totalProduk],
            ['Kategori', $totalKategori],
            ['Total stok', $totalStok.' unit'],
            ['Penjualan tercatat', 'Rp'.number_format($totalPenjualan, 0, ',', '.')],
        ] as [$label, $nilai])
            <div class="rounded-xl border border-line bg-white px-4 py-3.5">
                <p class="text-sm leading-[21px] text-muted">{{ $label }}</p>
                <p class="mt-3 text-2xl font-semibold leading-9 text-ink">{{ $nilai }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-4 mt-8 text-xl font-semibold leading-[30px] text-ink">Kelola usaha</h2>

    <div class="grid gap-5 md:grid-cols-2">
        @foreach ([
            ['Produk', 'admin.products.index', 'Tambah, lihat, ubah, dan hapus produk'],
            ['Kategori', 'admin.categories.index', 'Atur kelompok produk'],
            ['Stok', 'admin.stocks.index', 'Catat stok masuk dan koreksi jumlah'],
            ['Transaksi', 'admin.transactions.index', 'Catat penjualan dan perbarui stok'],
        ] as [$label, $route, $deskripsi])
            <div class="flex items-start gap-8 rounded-xl border border-line bg-white p-4">
                <x-button :href="route($route)" variant="secondary" class="shrink-0">{{ $label }}</x-button>
                <p class="pt-0.5 text-sm leading-[21px] text-muted">{{ $deskripsi }}</p>
            </div>
        @endforeach
    </div>

    @if ($stokHabis->isNotEmpty())
        <x-alert :title="$stokHabis->count().' produk kehabisan stok'" class="mt-6">
            {{ $stokHabis->join(', ', ' dan ') }} memiliki stok 0. Perbarui stok melalui menu Stok.
        </x-alert>
    @endif
@endsection
