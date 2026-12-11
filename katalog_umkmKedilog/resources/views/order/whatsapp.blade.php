@extends('layouts.public')

@section('title', 'Ringkasan Pesanan')

@section('content')
    <a href="{{ route('catalog.show', $product) }}" class="mb-4 inline-block text-sm text-indigo-700 hover:underline">&larr; Kembali ke detail</a>

    <div class="max-w-xl space-y-5 rounded-xl bg-white p-6 ring-1 ring-gray-200">
        <h1 class="text-xl font-semibold">Ringkasan Pesanan</h1>

        <dl class="space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Produk</dt><dd>{{ $product->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Kategori</dt><dd>{{ $product->category->name }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Harga</dt><dd>{{ $product->rupiah() }}</dd></div>
        </dl>

        <div>
            <p class="mb-1 text-sm font-medium">Pratinjau pesan</p>
            <p class="rounded-lg bg-gray-50 p-3 text-sm text-gray-700">{{ $message }}</p>
        </div>

        @if ($waUrl)
            <a href="{{ $waUrl }}" target="_blank" rel="noopener"
               class="inline-flex rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white hover:bg-green-700">
                Lanjut ke WhatsApp
            </a>
        @else
            <x-alert type="danger">Nomor WhatsApp penjual belum diatur (isi WHATSAPP_NUMBER di file .env).</x-alert>
        @endif
    </div>
@endsection
