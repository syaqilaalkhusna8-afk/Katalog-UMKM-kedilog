@extends('layouts.admin')

@section('title', 'Kategori produk')

@section('content')
    <x-page-title title="Kategori produk" subtitle="Kelompokkan produk. Kategori yang masih dipakai tidak dapat dihapus." />

    <div class="grid gap-8 xl:grid-cols-[minmax(0,550px)_minmax(0,328px)] xl:justify-between">
        <div>
            @php $cols = 'minmax(0,1fr) 70px 200px'; @endphp

            <x-table-head :cols="$cols">
                <span>Kategori</span>
                <span>Produk</span>
                <span>Tindakan</span>
            </x-table-head>

            @forelse ($categories as $category)
                <x-table-row :cols="$cols" class="py-[21px]">
                    <span class="text-sm text-muted">{{ $category->name }}</span>
                    <span class="text-sm text-muted">{{ $category->products_count }}</span>
                    <div class="flex flex-wrap gap-3">
                        <x-button :href="route('admin.categories.edit', $category)" variant="secondary">Ubah</x-button>
                        <x-confirm-delete
                            :action="route('admin.categories.destroy', $category)"
                            title="Hapus kategori ini?"
                            :message="$category->products_count > 0 ? null : 'Apakah kategori ini akan dihapus? Tindakan ini tidak dapat dibatalkan.'"
                            :blocked="$category->products_count > 0 ? 'Kategori masih dipakai oleh '.$category->products_count.' produk. Pindahkan atau hapus produk tersebut terlebih dahulu.' : null">
                            <p class="text-base font-semibold leading-6 text-ink">{{ $category->name }}</p>
                            <p class="text-sm text-muted">{{ $category->products_count > 0 ? 'Dipakai oleh '.$category->products_count.' produk.' : '0 produk' }}</p>
                        </x-confirm-delete>
                    </div>
                </x-table-row>
            @empty
                <x-table-row cols="1fr"><p class="text-sm text-muted">Belum ada kategori.</p></x-table-row>
            @endforelse

            <p class="mt-8 text-sm leading-[21px] text-muted">{{ $categories->count() }} kategori · {{ $totalProduk }} produk terkait</p>
        </div>

        {{-- Tambah kategori --}}
        <form method="POST" action="{{ route('admin.categories.store') }}"
              class="self-start rounded-xl border border-line bg-white p-5">
            @csrf
            <h2 class="text-xl font-semibold leading-[30px] text-ink">Tambah kategori</h2>

            <x-input label="Nama kategori" name="name" required placeholder="Contoh: Musiman" :value="old('name')" class="mt-7" />

            <p class="mt-7 text-sm leading-[21px] text-muted">
                Nama kategori harus unik.<br>Kategori baru belum memiliki produk.
            </p>

            <x-button class="mt-8">Simpan kategori</x-button>
        </form>
    </div>
@endsection
