@extends('layouts.admin')

@section('title', 'Detail dan ubah kategori')

@section('content')
    <x-page-title title="Detail dan ubah kategori" subtitle="Lihat keterkaitan produk sebelum mengubah nama kategori." />

    <div class="grid gap-8 xl:grid-cols-[minmax(0,530px)_minmax(0,328px)] xl:justify-between">
        <div>
            <p class="text-sm leading-[21px] text-muted">{{ $category->name }}</p>
            <p class="mt-4 text-sm leading-6 text-muted">{{ $category->products->count() }} produk menggunakan kategori ini</p>

            <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-8">
                @csrf
                @method('PUT')

                <x-input label="Nama kategori" name="name" required :value="old('name', $category->name)" autofocus />

                <div class="mt-8 flex gap-4">
                    <x-button>Simpan perubahan</x-button>
                    <x-button :href="route('admin.categories.index')" variant="secondary">Batal</x-button>
                </div>
            </form>

            <x-alert title="Catatan perubahan" class="mt-10">
                Nama kategori baru akan tampil di katalog dan daftar produk setelah disimpan.
            </x-alert>
        </div>

        <div class="self-start rounded-xl border border-line bg-white p-5">
            <h2 class="text-xl font-semibold leading-[27px] text-ink">Produk terkait</h2>

            <ul class="mt-6 space-y-4">
                @forelse ($category->products as $product)
                    <li class="text-base font-semibold leading-6 text-ink">{{ $product->name }}</li>
                @empty
                    <li class="text-sm text-muted">Belum ada produk.</li>
                @endforelse
            </ul>

            <p class="mt-6 text-sm leading-[21px] text-muted">Perubahan nama kategori berlaku untuk seluruh produk di dalamnya.</p>
        </div>
    </div>
@endsection
