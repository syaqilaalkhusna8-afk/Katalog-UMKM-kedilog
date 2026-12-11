@csrf

@php
    $editing = (bool) $transaction;

    // jumlah dan harga satuan yang sudah tercatat pada transaksi ini (saat ubah)
    $ownQty = $editing ? $transaction->items->pluck('quantity', 'product_id') : collect();
    $ownPrice = $editing ? $transaction->items->pluck('unit_price', 'product_id') : collect();

    $productData = $products->map(fn ($p) => [
        'id' => $p->id,
        'name' => $p->name,
        'price' => (int) ($ownPrice[$p->id] ?? $p->price),
        'stock' => (int) $p->stock,
        'own' => (int) ($ownQty[$p->id] ?? 0),
        'unit' => $p->unit ?: 'unit',
    ])->values();

    $rows = old('items')
        ? array_values(old('items'))
        : ($editing
            ? $transaction->items->map(fn ($i) => ['product_id' => $i->product_id, 'quantity' => $i->quantity])->values()->all()
            : [['product_id' => '', 'quantity' => 1]]);

    $itemErrors = collect($errors->get('items'))->merge(collect($errors->get('items.*'))->flatten())->unique()->values();
@endphp

<div class="grid gap-10 xl:grid-cols-[minmax(0,520px)_minmax(0,340px)] xl:justify-between">
    <div class="space-y-5">
        <div class="grid gap-5 sm:grid-cols-2">
            <x-input label="Tanggal" name="transaction_date" type="date" required
                     :value="old('transaction_date', $transaction?->transaction_date?->toDateString() ?? now()->toDateString())" />
            <x-input label="Pelanggan" name="customer_name" placeholder="Nama pelanggan" :value="old('customer_name', $transaction?->customer_name)" />
        </div>

        @foreach ($itemErrors as $message)
            <x-alert type="danger">{{ $message }}</x-alert>
        @endforeach

        <div id="item-rows" class="space-y-5"></div>

        <x-button type="button" variant="secondary" id="add-row">+ Tambah produk lain</x-button>

        <x-textarea label="Catatan" name="note">{{ old('note', $transaction?->note) }}</x-textarea>
    </div>

    {{-- Ringkasan dan dampak stok --}}
    <div class="self-start rounded-xl border border-line bg-white p-5">
        <h2 class="text-xl font-semibold leading-[30px] text-ink">Ringkasan transaksi</h2>

        <div id="summary" class="mt-6 space-y-6"></div>

        <div class="mt-6 flex items-center justify-between border-t border-line pt-4">
            <p class="text-sm font-semibold text-muted">Total</p>
            <p id="grand-total" class="text-base font-semibold text-primary">Rp0</p>
        </div>
    </div>
</div>

<div class="mt-10 flex gap-4">
    <x-button>Simpan transaksi</x-button>
    <x-button :href="$editing ? route('admin.transactions.show', $transaction) : route('admin.transactions.index')" variant="secondary">Batal</x-button>
</div>

<p class="mt-6 text-[13px] leading-5 text-muted">Validasi: jumlah &gt; 0 dan tidak melebihi stok. Jika berhasil, tampilkan pesan dan saldo terbaru.</p>

@push('scripts')
    <script>
        (() => {
            const products = @json($productData);
            const initialRows = @json($rows);
            const editing = @json($editing);
            const rowsEl = document.getElementById('item-rows');
            const summaryEl = document.getElementById('summary');
            const totalEl = document.getElementById('grand-total');
            const rupiah = n => 'Rp' + Number(n).toLocaleString('id-ID');
            const fieldClass = 'block h-11 w-full rounded-lg border border-line bg-white px-3 text-sm text-ink focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary';
            const labelClass = 'block text-sm font-semibold leading-[21px] text-ink';
            let index = 0;

            function field(labelText, control) {
                const box = document.createElement('div');
                box.className = 'space-y-2';
                const label = document.createElement('label');
                label.className = labelClass;
                label.textContent = labelText;
                box.append(label, control);
                return box;
            }

            function addRow(row) {
                const i = index++;
                const wrap = document.createElement('div');
                wrap.className = 'space-y-5 rounded-xl border border-line bg-white p-4';
                wrap.dataset.row = '1';

                const select = document.createElement('select');
                select.name = 'items[' + i + '][product_id]';
                select.className = fieldClass;
                select.add(new Option('Pilih produk', ''));
                products.forEach(p => {
                    const option = new Option(p.name, p.id);
                    option.selected = String(p.id) === String(row.product_id);
                    select.add(option);
                });

                const qty = document.createElement('input');
                qty.type = 'number';
                qty.min = 1;
                qty.name = 'items[' + i + '][quantity]';
                qty.value = row.quantity;
                qty.className = fieldClass;

                const price = document.createElement('input');
                price.type = 'text';
                price.readOnly = true;
                price.className = fieldClass + ' bg-canvas text-muted';
                price.dataset.price = '1';

                const grid = document.createElement('div');
                grid.className = 'grid gap-5 sm:grid-cols-2';
                grid.append(field('Jumlah terjual *', qty), field('Harga satuan (Rp)', price));

                const remove = document.createElement('button');
                remove.type = 'button';
                remove.className = 'text-sm font-semibold text-danger hover:underline';
                remove.textContent = 'Hapus produk ini';
                remove.addEventListener('click', () => {
                    if (rowsEl.children.length > 1) { wrap.remove(); refresh(); }
                });

                wrap.append(field('Produk *', select), grid, remove);
                wrap.addEventListener('input', refresh);
                rowsEl.appendChild(wrap);
            }

            function line(text, className) {
                const p = document.createElement('p');
                p.className = className;
                p.textContent = text;
                return p;
            }

            function refresh() {
                summaryEl.replaceChildren();
                let total = 0;

                rowsEl.querySelectorAll('[data-row]').forEach(wrap => {
                    const select = wrap.querySelector('select');
                    const qty = parseInt(wrap.querySelector('input[type=number]').value, 10) || 0;
                    const priceInput = wrap.querySelector('[data-price]');
                    const p = products.find(item => String(item.id) === select.value);

                    priceInput.value = p ? p.price : '';
                    if (!p) return;

                    const subtotal = p.price * qty;
                    total += subtotal;

                    const block = document.createElement('div');
                    block.className = 'space-y-2';
                    block.append(
                        line(p.name, 'text-base font-semibold leading-6 text-ink'),
                        line(rupiah(p.price), 'text-sm font-semibold text-primary'),
                        line(qty + ' × ' + rupiah(p.price) + ' = ' + rupiah(subtotal), 'pt-2 text-[17px] font-semibold leading-[26px] text-muted'),
                        line('Stok saat ini', 'pt-3 text-sm text-muted'),
                        line(p.stock + ' ' + p.unit, 'text-sm text-muted'),
                    );

                    const diff = qty - p.own;
                    const after = p.stock - diff;
                    const result = editing && p.own > 0
                        ? 'Jumlah awal: ' + p.own + ' → baru: ' + qty + '\nStok akhir: ' + p.stock + ' − (' + qty + ' − ' + p.own + ') = ' + after + ' ' + p.unit
                        : 'Jumlah terjual: ' + qty + ' ' + p.unit + '\nStok akhir: ' + p.stock + ' − ' + qty + ' = ' + after + ' ' + p.unit;

                    const res = line(result, 'pt-3 text-base leading-6 whitespace-pre-line ' + (after < 0 ? 'text-danger' : 'text-muted'));
                    block.appendChild(res);
                    summaryEl.appendChild(block);
                });

                if (!summaryEl.children.length) {
                    summaryEl.appendChild(line('Pilih produk untuk melihat ringkasan dan dampak stok.', 'text-sm text-muted'));
                }

                totalEl.textContent = rupiah(total);
            }

            document.getElementById('add-row').addEventListener('click', () => { addRow({ product_id: '', quantity: 1 }); refresh(); });
            initialRows.forEach(addRow);
            refresh();
        })();
    </script>
@endpush
