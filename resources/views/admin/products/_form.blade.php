@csrf

@php
    $editing = (bool) $product;
@endphp

<div class="grid gap-10 xl:grid-cols-[minmax(0,550px)_minmax(0,316px)] xl:justify-between">
    <div class="space-y-5">
        <x-input label="Nama produk" name="name" required placeholder="Contoh: Keripik pisang" :value="old('name', $product?->name)" autofocus />

        <div class="grid gap-5 sm:grid-cols-2">
            <x-select label="Kategori" name="category_id" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-select>

            <x-input label="Harga (Rp)" name="price" type="number" min="0" required :value="old('price', $product?->price)" />

            @if ($editing)
                <div class="space-y-2">
                    <x-input label="Stok saat ini" name="stok_saat_ini" :value="$product->stock" readonly />
                    <p class="text-[13px] text-muted">Ubah stok lewat menu Stok.</p>
                </div>
            @else
                <x-input label="Stok awal" name="stock" type="number" min="0" required :value="old('stock', 0)" />
            @endif

            <x-input label="Satuan" name="unit" placeholder="unit" :value="old('unit', $product?->unit)" />
        </div>

        <x-textarea label="Deskripsi" name="description">{{ old('description', $product?->description) }}</x-textarea>
    </div>

    {{-- Foto produk --}}
    <div>
        <x-product-photo :product="$product ?? new \App\Models\Product()" id="photo-preview" class="h-[200px]" />

        <div class="mt-5">
            <label for="photo" class="inline-flex cursor-pointer items-center rounded-lg border border-line bg-white px-[18px] py-2.5 text-sm font-semibold leading-[21px] text-primary hover:bg-tint">
                {{ $editing ? 'Ganti foto' : 'Unggah foto' }}
            </label>
            <input id="photo" name="photo" type="file" accept="image/png,image/jpeg" class="sr-only">
        </div>

        <p class="mt-4 text-sm leading-[21px] text-muted">Foto produk<br>JPG / PNG · maksimal 5 MB</p>

        @error('photo')
            <p class="mt-2 text-[13px] text-danger">{{ $message }}</p>
        @enderror

        @if ($editing)
            <p class="mt-6 text-base font-semibold leading-6 text-ink">{{ $product->name }}</p>
            <p class="mt-1 text-sm font-semibold text-primary">{{ $product->rupiah() }}</p>
        @endif
    </div>
</div>

<div class="mt-10 flex gap-4">
    <x-button>{{ $editing ? 'Simpan perubahan' : 'Simpan produk' }}</x-button>
    <x-button :href="route('admin.products.index')" variant="secondary">Batal</x-button>
</div>

<p class="mt-6 text-[13px] leading-5 text-muted">* Wajib diisi. Data tidak valid ditandai sebelum disimpan.</p>

@push('scripts')
    <script>
        document.getElementById('photo').addEventListener('change', function () {
            const file = this.files[0];
            if (!file) return;

            const box = document.getElementById('photo-preview');
            box.replaceChildren();

            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'h-full w-full object-cover';
            box.appendChild(img);
        });
    </script>
@endpush
