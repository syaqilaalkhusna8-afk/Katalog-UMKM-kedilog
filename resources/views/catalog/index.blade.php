@extends('layouts.public')

@section('title', 'Katalog produk')

@section('content')
    @php
        $filtered = request()->filled('q') || request()->filled('kategori');
        $activeCategory = $categories->firstWhere('id', (int) request('kategori'));
    @endphp

    <div class="flex flex-col gap-9 lg:flex-row lg:items-start">
        {{-- UI / Filter katalog --}}
        <aside class="w-full shrink-0 rounded-xl border border-line bg-white px-3.5 py-5 lg:w-[180px]">
            <p class="mb-4 text-[13px] font-semibold uppercase leading-5 text-ink">Kategori</p>

            <nav class="flex flex-col gap-4">
                @if ($activeCategory)
                    <a href="{{ route('catalog.index', array_filter(['q' => request('q')])) }}"
                       class="rounded-lg px-2 py-[9px] text-sm leading-6 text-muted hover:text-primary">Semua produk</a>
                @else
                    <x-button :href="route('catalog.index', array_filter(['q' => request('q')]))" variant="secondary">Semua produk</x-button>
                @endif

                @foreach ($categories as $category)
                    <a href="{{ route('catalog.index', array_filter(['kategori' => $category->id, 'q' => request('q')])) }}"
                       class="rounded-lg px-2 py-[9px] text-sm leading-6 {{ $activeCategory?->id === $category->id ? 'bg-tint font-semibold text-primary' : 'text-muted hover:text-primary' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </nav>
        </aside>

        <section class="min-w-0 flex-1">
            <h1 class="text-[28px] font-semibold leading-[42px] text-ink">{{ $filtered ? 'Hasil pencarian' : 'Katalog produk' }}</h1>

            <form method="GET" action="{{ route('catalog.index') }}" class="mt-3 flex gap-4">
                @if ($activeCategory)
                    <input type="hidden" name="kategori" value="{{ $activeCategory->id }}">
                @endif
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
                       class="h-11 min-w-0 flex-1 rounded-lg border border-line bg-white px-3.5 text-sm text-ink placeholder:text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <x-button>Cari</x-button>
            </form>

            @if ($filtered)
                <p class="mt-5 text-sm leading-6 text-muted">
                    Kategori: {{ $activeCategory?->name ?? 'Semua' }}  /  {{ $products->total() }} produk ditemukan
                </p>
            @else
                {{-- UI / Banner katalog --}}
                <div class="mt-5 rounded-xl bg-tint px-[30px] py-[22px]">
                    <p class="text-xl font-semibold leading-[30px] text-primary">Temukan produk UMKM lokal</p>
                    <p class="mt-2 text-[13px] text-muted">Pilihan makanan, minuman, dan kerajinan dari pelaku usaha lokal.</p>
                </div>
            @endif

            @if ($products->isEmpty())
                <x-alert title="Produk tidak ditemukan" class="mt-6">Coba kata kunci atau kategori lain.</x-alert>
                <x-button :href="route('catalog.index')" variant="secondary" class="mt-5">Lihat semua produk</x-button>
            @else
                <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="mt-6">{{ $products->links() }}</div>
            @endif
        </section>
    </div>
@endsection
