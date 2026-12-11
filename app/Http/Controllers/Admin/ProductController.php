<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** Daftar produk (A03). */
    public function index(Request $request): View
    {
        return view('admin.products.index', [
            'products' => Product::with('category')
                ->withCount('transactionItems')
                ->filter($request->query('q'))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    /** Form tambah produk (A04). */
    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = collect($request->validated())->except('photo')->all();
        $data['unit'] = ($data['unit'] ?? '') ?: 'unit';

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        DB::transaction(function () use ($data) {
            $product = Product::create($data);

            // Stok awal dicatat sebagai riwayat stok masuk
            if ($product->stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'quantity' => $product->stock,
                    'balance_after' => $product->stock,
                    'note' => 'Stok awal',
                ]);
            }
        });

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /** Form ubah produk (A05). Stok tidak diubah di sini, melainkan lewat modul Stok. */
    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = collect($request->validated())->except('photo')->all();
        $data['unit'] = ($data['unit'] ?? '') ?: 'unit';

        if ($request->hasFile('photo')) {
            if ($product->photo) {
                Storage::disk('public')->delete($product->photo);
            }

            $data['photo'] = $request->file('photo')->store('products', 'public');
        }

        $product->update($data);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    /** Hapus produk (A06): ditolak jika sudah pernah masuk transaksi. */
    public function destroy(Product $product): RedirectResponse
    {
        if ($product->transactionItems()->exists()) {
            return redirect()
                ->route('admin.products.index')
                ->with('error', "Produk \"{$product->name}\" sudah tercatat di transaksi dan tidak dapat dihapus.");
        }

        if ($product->photo) {
            Storage::disk('public')->delete($product->photo);
        }

        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
