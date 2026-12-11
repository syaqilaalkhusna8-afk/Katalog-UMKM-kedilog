@extends('layouts.public')

@section('title', 'Katalog')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Katalog Produk</h1>

    <form method="GET" action="{{ route('catalog.index') }}" class="mb-6 flex flex-wrap gap-3">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
               class="min-w-48 flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm">
        <select name="kategori" class="rounded-lg border border-gray-300 px-3 py-2 text-sm">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-button>Cari</x-button>
    </form>

    @forelse ($products as $product)
        @if ($loop->first)
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @endif

        <x-product-card :product="$product" />

        @if ($loop->last)
            </div>
        @endif
    @empty
        <x-alert>Produk tidak ditemukan. Coba kata kunci atau kategori lain.</x-alert>
    @endforelse

    <div class="mt-6">{{ $products->links() }}</div>
@endsection
