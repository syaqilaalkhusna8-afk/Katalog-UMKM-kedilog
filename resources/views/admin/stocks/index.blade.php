@extends('layouts.admin')

@section('title', 'Stok produk')

@section('content')
    @php
        $jenis = [
            'masuk' => 'Stok masuk',
            'koreksi' => 'Koreksi',
            'keluar' => 'Terjual (transaksi)',
            'retur' => 'Dikembalikan (transaksi)',
        ];
        $cols = 'minmax(0,1.2fr) minmax(0,.9fr) minmax(0,.6fr) 270px';
    @endphp

    <x-page-title title="Stok produk" subtitle="Lihat ketersediaan, catat stok masuk, atau koreksi saldo persediaan." />

    <form method="GET" action="{{ route('admin.stocks.index') }}" class="mb-7">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk..."
               class="h-11 w-full rounded-lg border border-line bg-white px-3.5 text-sm text-ink placeholder:text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
    </form>

    <x-table-head :cols="$cols">
        <span>Produk</span>
        <span>Stok saat ini</span>
        <span>Status</span>
        <span>Tindakan</span>
    </x-table-head>

    @forelse ($products as $product)
        @php
            $last = $latest[$product->id] ?? null;
            $deletable = $last && in_array($last->type, ['masuk', 'koreksi'], true);
        @endphp

        <x-table-row :cols="$cols" class="py-4">
            <p class="text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
            <p class="text-sm text-muted">{{ $product->stockLabel() }}</p>
            <p class="text-sm font-semibold text-muted">{{ $product->isAvailable() ? 'Tersedia' : 'Habis' }}</p>
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('admin.stocks.create', ['product_id' => $product->id])" variant="secondary">Tambah / ubah</x-button>

                <x-confirm-delete
                    :action="$deletable ? route('admin.stocks.destroy', $last) : '#'"
                    title="Hapus data stok terpilih?"
                    message="Sistem memeriksa izin sebelum menghapus data stok."
                    :blocked="$deletable ? null : 'Tidak ada riwayat stok manual terbaru yang dapat dihapus untuk produk ini. Riwayat dari transaksi dikelola lewat menu Transaksi.'">
                    <p class="text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
                    <p class="text-sm text-muted">{{ $product->stockLabel() }}</p>

                    @if ($deletable)
                        <x-alert class="mt-4" title="Riwayat yang akan dihapus">
                            {{ $jenis[$last->type] }} {{ $last->quantity > 0 ? '+' : '' }}{{ $last->quantity }} pada {{ $last->created_at->format('d/m/Y H:i') }}.
                            Efeknya pada stok produk akan dibatalkan.
                        </x-alert>
                    @endif
                </x-confirm-delete>
            </div>
        </x-table-row>
    @empty
        <x-table-row cols="1fr"><p class="text-sm text-muted">Produk tidak ditemukan.</p></x-table-row>
    @endforelse

    <h2 class="mb-4 mt-10 text-xl font-semibold leading-[30px] text-ink">Riwayat perubahan stok</h2>

    @php $histCols = '150px minmax(0,1fr) minmax(0,1fr) 90px 80px minmax(0,1fr)'; @endphp

    <x-table-head :cols="$histCols">
        <span>Waktu</span>
        <span>Produk</span>
        <span>Jenis</span>
        <span>Perubahan</span>
        <span>Saldo</span>
        <span>Catatan</span>
    </x-table-head>

    @forelse ($movements as $movement)
        <x-table-row :cols="$histCols" class="py-3 text-sm">
            <span class="text-muted">{{ $movement->created_at->format('d/m/Y H:i') }}</span>
            <span class="font-semibold text-ink">{{ $movement->product->name }}</span>
            <span class="text-muted">{{ $jenis[$movement->type] ?? $movement->type }}</span>
            <span class="font-semibold {{ $movement->quantity < 0 ? 'text-danger' : 'text-primary' }}">{{ $movement->quantity > 0 ? '+' : '' }}{{ $movement->quantity }}</span>
            <span class="text-muted">{{ $movement->balance_after }}</span>
            <span class="text-muted">{{ $movement->note }}</span>
        </x-table-row>
    @empty
        <x-table-row cols="1fr"><p class="text-sm text-muted">Belum ada riwayat stok.</p></x-table-row>
    @endforelse

    <div class="mt-4">{{ $movements->links() }}</div>
@endsection
