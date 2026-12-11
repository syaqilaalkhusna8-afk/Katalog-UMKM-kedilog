@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Dashboard</h1>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Total produk', $totalProduk],
            ['Total kategori', $totalKategori],
            ['Total stok', $totalStok],
            ['Total penjualan', 'Rp '.number_format($totalPenjualan, 0, ',', '.')],
        ] as [$label, $nilai])
            <div class="rounded-xl bg-white p-5 ring-1 ring-gray-200">
                <p class="text-sm text-gray-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-semibold">{{ $nilai }}</p>
            </div>
        @endforeach
    </div>
@endsection
