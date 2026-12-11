@extends('layouts.public')

@section('title', $product->name)

@section('content')
    <a href="{{ route('catalog.index') }}" class="mb-4 inline-block text-sm text-indigo-700 hover:underline">&larr; Kembali ke katalog</a>

    <div class="grid gap-8 rounded-xl bg-white p-6 ring-1 ring-gray-200 md:grid-cols-2">
        <div class="flex h-72 items-center justify-center rounded-lg bg-gray-100 text-sm text-gray-400">
            @if ($product->photo)
                <img src="{{ asset('storage/'.$product->photo) }}" alt="{{ $product->name }}" class="h-full w-full rounded-lg object-cover">
            @else
                Tanpa foto
            @endif
        </div>

        <div class="space-y-4">
            <p class="text-sm text-gray-500">{{ $product->category->name }}</p>
            <h1 class="text-2xl font-semibold">{{ $product->name }}</h1>
            <p class="text-xl text-indigo-700">{{ $product->rupiah() }}</p>
            <p class="text-sm text-gray-600">{{ $product->description }}</p>

            @if ($product->isAvailable())
                <p class="text-sm text-green-700">Stok tersedia: {{ $product->stock }}</p>
                <a href="{{ route('order.whatsapp', $product) }}"
                   class="inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                    Pesan via WhatsApp
                </a>
            @else
                <x-alert type="danger">Stok habis.</x-alert>
                <x-button type="button" disabled>Pesan via WhatsApp</x-button>
            @endif
        </div>
    </div>
@endsection
