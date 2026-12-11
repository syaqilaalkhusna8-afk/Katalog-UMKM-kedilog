@extends('layouts.admin')

@section('title', 'Produk')

@section('content')
    <x-page-title title="Produk" subtitle="Kelola data, foto, harga, kategori, dan stok produk." />

    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-7 flex gap-8">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
               class="h-11 min-w-0 flex-1 rounded-lg border border-line bg-white px-3.5 text-sm text-ink placeholder:text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
        <x-button :href="route('admin.products.create')">+ Tambah produk</x-button>
    </form>

    @php $cols = 'minmax(0,1.3fr) minmax(0,.8fr) minmax(0,.7fr) 200px'; @endphp

    <x-table-head :cols="$cols">
        <span>Produk / kategori</span>
        <span>Harga</span>
        <span>Stok</span>
        <span>Tindakan</span>
    </x-table-head>

    @forelse ($products as $product)
        <x-table-row :cols="$cols" class="py-3">
            <div class="min-w-0">
                <p class="truncate text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
                <p class="mt-1 text-sm leading-[21px] text-muted">{{ $product->category->name }}</p>
            </div>
            <p class="text-sm font-semibold text-primary">{{ $product->rupiah() }}</p>
            <p class="text-sm {{ $product->isAvailable() ? 'text-muted' : 'font-semibold text-danger' }}">{{ $product->stockLabel() }}</p>
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('admin.products.edit', $product)" variant="secondary">Lihat / ubah</x-button>
                <x-confirm-delete
                    :action="route('admin.products.destroy', $product)"
                    title="Hapus produk ini?"
                    message="Produk akan dihapus dari katalog. Tindakan ini tidak dapat dibatalkan."
                    :blocked="$product->transaction_items_count > 0 ? 'Produk sudah tercatat di '.$product->transaction_items_count.' transaksi sehingga tidak dapat dihapus.' : null">
                    <p class="text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
                    <p class="text-sm font-semibold text-primary">{{ $product->rupiah() }}</p>
                </x-confirm-delete>
            </div>
        </x-table-row>
    @empty
        <x-table-row cols="1fr"><p class="text-sm text-muted">Belum ada produk.</p></x-table-row>
    @endforelse

    <p class="mt-5 text-sm leading-[21px] text-muted">Menampilkan {{ $products->count() }} dari {{ $products->total() }} produk</p>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
