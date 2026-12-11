@extends('layouts.admin')

@section('title', 'Tambah dan koreksi stok')

@section('content')
    @php
        $type = old('type', 'masuk');
        $productData = $products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'stock' => $p->stock, 'unit' => $p->unit ?: 'unit'])->values();
        $deletable = $latest && in_array($latest->type, ['masuk', 'koreksi'], true);
    @endphp

    <x-page-title title="Tambah dan koreksi stok" subtitle="Pilih jenis perubahan, masukkan jumlah, lalu periksa saldo akhir." />

    <form method="POST" action="{{ route('admin.stocks.store') }}" id="stock-form">
        @csrf

        <div class="flex gap-6">
            <button type="button" data-mode="masuk"
                    class="mode-btn rounded-lg border px-[18px] py-2.5 text-sm font-semibold leading-[21px]">Stok masuk</button>
            <button type="button" data-mode="koreksi"
                    class="mode-btn rounded-lg border px-[18px] py-2.5 text-sm font-semibold leading-[21px]">Koreksi stok</button>
        </div>

        <div class="mt-7 grid gap-10 xl:grid-cols-[minmax(0,520px)_minmax(0,340px)] xl:justify-between">
            <div class="space-y-5">
                <x-select label="Produk" name="product_id" required>
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" @selected(old('product_id', $selected) == $product->id)>{{ $product->name }}</option>
                    @endforeach
                </x-select>

                <x-select label="Jenis perubahan" name="type" required>
                    <option value="masuk" @selected($type === 'masuk')>Stok masuk</option>
                    <option value="koreksi" @selected($type === 'koreksi')>Koreksi stok</option>
                </x-select>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2">
                        <label for="quantity" id="quantity-label" class="block text-sm font-semibold leading-[21px] text-ink">Jumlah stok masuk *</label>
                        <input id="quantity" name="quantity" type="number" min="0" value="{{ old('quantity') }}"
                               class="block h-11 w-full rounded-lg border bg-white px-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary {{ $errors->has('quantity') ? 'border-danger' : 'border-line' }}">
                        @error('quantity')
                            <p class="text-[13px] text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-input label="Catatan" name="note" placeholder="Contoh: Restok dari produksi" :value="old('note')" />
                </div>
            </div>

            {{-- Pratinjau saldo stok --}}
            <div class="self-start rounded-xl border border-line bg-white p-5">
                <h2 class="text-xl font-semibold leading-[30px] text-ink">Pratinjau perubahan</h2>

                <p id="preview-name" class="mt-6 text-base font-semibold leading-6 text-ink">Pilih produk</p>
                <p id="preview-stock" class="mt-3 text-sm leading-[21px] text-muted"></p>
                <p id="preview-result" class="mt-5 text-base leading-6 text-muted"></p>

                <p class="mt-8 text-sm leading-[21px] text-muted">
                    Mode koreksi: isi jumlah akhir.<br>Jumlah tidak boleh negatif.
                </p>
            </div>
        </div>

        <div class="mt-10 flex flex-wrap gap-4">
            <x-button>Simpan stok</x-button>
            <x-button :href="route('admin.stocks.index')" variant="secondary">Batal</x-button>
        </div>
    </form>

    @if ($deletable)
        <div class="mt-4">
            <x-confirm-delete
                :action="route('admin.stocks.destroy', $latest)"
                variant="danger"
                label="Hapus Stok"
                title="Hapus data stok terpilih?"
                message="Sistem memeriksa izin sebelum menghapus data stok.">
                <x-alert title="Riwayat yang akan dihapus">
                    {{ $latest->type === 'masuk' ? 'Stok masuk' : 'Koreksi' }} {{ $latest->quantity > 0 ? '+' : '' }}{{ $latest->quantity }}
                    pada {{ $latest->created_at->format('d/m/Y H:i') }}. Efeknya pada stok produk akan dibatalkan.
                </x-alert>
            </x-confirm-delete>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        (() => {
            const products = @json($productData);
            const form = document.getElementById('stock-form');
            const product = form.elements['product_id'];
            const type = form.elements['type'];
            const qty = form.elements['quantity'];
            const label = document.getElementById('quantity-label');
            const nameEl = document.getElementById('preview-name');
            const stockEl = document.getElementById('preview-stock');
            const resultEl = document.getElementById('preview-result');
            const buttons = document.querySelectorAll('.mode-btn');

            const on = ['border-primary', 'bg-primary', 'text-white'];
            const off = ['border-line', 'bg-white', 'text-primary'];

            function paintButtons() {
                buttons.forEach(btn => {
                    const active = btn.dataset.mode === type.value;
                    btn.classList.remove(...(active ? off : on));
                    btn.classList.add(...(active ? on : off));
                });
            }

            function refresh() {
                const item = products.find(p => String(p.id) === product.value);
                const isIn = type.value === 'masuk';
                const value = parseInt(qty.value, 10);

                label.textContent = isIn ? 'Jumlah stok masuk *' : 'Stok sebenarnya (jumlah akhir) *';
                qty.min = isIn ? 1 : 0;
                paintButtons();

                if (!item) {
                    nameEl.textContent = 'Pilih produk';
                    stockEl.textContent = '';
                    resultEl.textContent = '';
                    return;
                }

                nameEl.textContent = item.name;
                stockEl.textContent = item.stock + ' ' + item.unit;

                if (Number.isNaN(value)) {
                    resultEl.textContent = '';
                    return;
                }

                if (isIn) {
                    resultEl.textContent = 'Stok masuk: ' + value + ' unit\nSaldo akhir: ' + item.stock + ' + ' + value + ' = ' + (item.stock + value) + ' unit';
                } else {
                    const diff = value - item.stock;
                    resultEl.textContent = 'Stok sebenarnya: ' + value + ' unit\nSelisih: ' + (diff > 0 ? '+' : '') + diff + ' → saldo akhir ' + value + ' unit';
                }
            }

            buttons.forEach(btn => btn.addEventListener('click', () => { type.value = btn.dataset.mode; refresh(); }));
            [product, type, qty].forEach(el => el.addEventListener('input', refresh));
            resultEl.style.whiteSpace = 'pre-line';
            refresh();
        })();
    </script>
@endpush
