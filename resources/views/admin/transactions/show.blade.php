@extends('layouts.admin')

@section('title', 'Detail transaksi')

@section('content')
    <x-page-title title="Detail transaksi" subtitle="Catatan penjualan dan informasi produk pada transaksi." />

    <div class="rounded-xl border border-line bg-white p-6">
        <div class="flex flex-wrap gap-x-16 gap-y-3">
            <p class="text-base font-semibold leading-6 text-ink">{{ $transaction->code() }}</p>
            <p class="text-sm leading-6 text-muted">{{ $transaction->dateLabel() }}</p>
        </div>

        <p class="mt-6 text-[13px] font-semibold leading-5 text-muted">Pelanggan</p>
        <p class="mt-2 text-sm leading-6 text-ink">{{ $transaction->customer_name ?: '-' }}</p>

        @if ($transaction->note)
            <p class="mt-5 text-[13px] font-semibold leading-5 text-muted">Catatan</p>
            <p class="mt-2 text-sm leading-6 text-ink">{{ $transaction->note }}</p>
        @endif

        @php $cols = 'minmax(0,1.3fr) minmax(0,1fr) minmax(0,.7fr) minmax(0,1fr)'; @endphp

        <div class="mt-8">
            <x-table-head :cols="$cols">
                <span>Produk</span>
                <span>Harga satuan</span>
                <span>Jumlah</span>
                <span>Subtotal</span>
            </x-table-head>

            @foreach ($transaction->items as $item)
                <x-table-row :cols="$cols" class="py-3.5">
                    <span class="text-base font-semibold text-ink">{{ $item->product->name }}</span>
                    <span class="text-sm text-muted">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    <span class="text-sm text-muted">{{ $item->quantity }} {{ $item->product->unit ?: 'unit' }}</span>
                    <span class="text-sm font-semibold text-primary">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </x-table-row>
            @endforeach
        </div>

        <div class="mt-7 flex items-center justify-between">
            <p class="text-base font-semibold leading-6 text-ink">Total transaksi</p>
            <p class="text-base font-semibold leading-6 text-primary">{{ $transaction->totalRupiah() }}</p>
        </div>
    </div>

    <div class="mt-7 flex flex-wrap items-center gap-4">
        <x-button :href="route('admin.transactions.index')" variant="secondary">Kembali ke daftar</x-button>
        <x-button :href="route('admin.transactions.edit', $transaction)" variant="secondary">Ubah transaksi</x-button>
        <x-confirm-delete
            :action="route('admin.transactions.destroy', $transaction)"
            title="Hapus transaksi ini?"
            warning="Stok produk pada transaksi ini akan dikembalikan."
            message="Setelah konfirmasi, transaksi dihapus dan stok dikembalikan. Tindakan ini tidak dapat dibatalkan.">
            <p class="text-sm"><span class="font-semibold text-ink">{{ $transaction->code() }}</span> · {{ $transaction->customer_name ?: 'Tanpa nama' }}</p>
            @foreach ($transaction->items as $item)
                <p class="text-sm text-muted">{{ $item->product->name }} · {{ $item->quantity }} {{ $item->product->unit ?: 'unit' }}</p>
            @endforeach
            <p class="text-sm font-semibold text-primary">Total {{ $transaction->totalRupiah() }}</p>
        </x-confirm-delete>
    </div>

    <p class="mt-6 text-sm leading-[21px] text-muted">Transaksi ini sudah tercatat; stok saat ini telah diperbarui.</p>
@endsection
