@extends('layouts.admin')

@section('title', 'Transaksi penjualan')

@section('content')
    <x-page-title title="Transaksi penjualan" subtitle="Catat transaksi dari pemesanan WhatsApp. Stok diperbarui setelah pencatatan." />

    <form method="GET" action="{{ route('admin.transactions.index') }}" class="mb-7 flex gap-8">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nomor transaksi / pelanggan..."
               class="h-11 min-w-0 flex-1 rounded-lg border border-line bg-white px-3.5 text-sm text-ink placeholder:text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
        <x-button :href="route('admin.transactions.create')">+ Catat transaksi</x-button>
    </form>

    @php $cols = 'minmax(0,1fr) minmax(0,.8fr) minmax(0,.8fr) 270px'; @endphp

    <x-table-head :cols="$cols">
        <span>Transaksi / tanggal</span>
        <span>Pelanggan</span>
        <span>Total</span>
        <span>Tindakan</span>
    </x-table-head>

    @forelse ($transactions as $transaction)
        <x-table-row :cols="$cols" class="rounded-xl py-5">
            <div>
                <p class="text-sm font-semibold leading-[21px] text-ink">{{ $transaction->code() }}</p>
                <p class="mt-2 text-sm leading-[21px] text-muted">{{ $transaction->dateLabel() }}</p>
            </div>
            <p class="text-sm text-ink">{{ $transaction->customer_name ?: '-' }}</p>
            <p class="text-sm font-semibold text-primary">{{ $transaction->totalRupiah() }}</p>
            <div class="flex flex-wrap gap-3">
                <x-button :href="route('admin.transactions.show', $transaction)" variant="secondary">Lihat</x-button>
                <x-button :href="route('admin.transactions.edit', $transaction)" variant="secondary">Ubah</x-button>

                <x-confirm-delete
                    :action="route('admin.transactions.destroy', $transaction)"
                    title="Hapus transaksi ini?"
                    warning="Stok produk pada transaksi ini akan dikembalikan."
                    message="Setelah konfirmasi, transaksi dihapus dan stok dikembalikan. Tindakan ini tidak dapat dibatalkan.">
                    <p class="text-sm"><span class="font-semibold text-ink">{{ $transaction->code() }}</span> · {{ $transaction->customer_name ?: 'Tanpa nama' }}</p>
                    <p class="text-sm font-semibold text-primary">Total {{ $transaction->totalRupiah() }}</p>
                </x-confirm-delete>
            </div>
        </x-table-row>
    @empty
        <x-table-row cols="1fr"><p class="text-sm text-muted">Belum ada transaksi.</p></x-table-row>
    @endforelse

    <div class="mt-10 rounded-xl border border-line bg-white px-[19px] py-4">
        <p class="text-base font-semibold leading-6 text-muted">{{ $transactions->total() }} transaksi tercatat</p>
        <p class="mt-2.5 text-xl font-semibold leading-[30px] text-ink">Total penjualan: Rp{{ number_format($totalPenjualan, 0, ',', '.') }}</p>
    </div>

    <div class="mt-4">{{ $transactions->links() }}</div>
@endsection
