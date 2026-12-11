<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StockController extends Controller
{
    /** Daftar stok per produk (A10) beserta riwayat perubahan stok. */
    public function index(Request $request): View
    {
        $search = $request->query('q');

        // riwayat terbaru tiap produk: hanya yang manual (masuk / koreksi) boleh dihapus (A12)
        $latestIds = StockMovement::selectRaw('max(id) as id')->groupBy('product_id')->pluck('id');

        return view('admin.stocks.index', [
            'products' => Product::filter($search)->orderBy('name')->get(),
            'latest' => StockMovement::whereIn('id', $latestIds)->get()->keyBy('product_id'),
            'movements' => StockMovement::with('product')->latest('id')->paginate(10)->withQueryString(),
        ]);
    }

    /** Form tambah / koreksi stok (A11). */
    public function create(Request $request): View
    {
        $selected = $request->integer('product_id') ?: null;

        $latest = null;

        if ($selected) {
            $latest = StockMovement::where('product_id', $selected)->latest('id')->first();
        }

        return view('admin.stocks.create', [
            'products' => Product::orderBy('name')->get(),
            'selected' => $selected,
            'latest' => $latest,
        ]);
    }

    public function store(StockRequest $request, StockService $stock): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $stock) {
            if ($data['type'] === 'masuk') {
                $stock->apply((int) $data['product_id'], (int) $data['quantity'], 'masuk', $data['note'] ?? null);
            } else {
                $stock->setTo((int) $data['product_id'], (int) $data['quantity'], $data['note'] ?? null);
            }
        });

        return redirect()
            ->route('admin.stocks.index')
            ->with('success', 'Perubahan stok berhasil dicatat.');
    }

    /**
     * Hapus riwayat stok (A12). Hanya boleh jika:
     *  - jenisnya manual (masuk / koreksi), bukan dari transaksi,
     *  - merupakan riwayat terbaru produk tersebut (agar saldo riwayat lain tetap benar),
     *  - stok tidak menjadi negatif setelah efeknya dibatalkan.
     */
    public function destroy(StockMovement $stock): RedirectResponse
    {
        $back = redirect()->route('admin.stocks.index');

        if (! in_array($stock->type, ['masuk', 'koreksi'], true)) {
            return $back->with('error', 'Riwayat dari transaksi tidak dapat dihapus di sini. Ubah atau hapus lewat menu Transaksi.');
        }

        $latestId = (int) StockMovement::where('product_id', $stock->product_id)->max('id');

        if ($stock->id !== $latestId) {
            return $back->with('error', 'Hanya riwayat terbaru suatu produk yang dapat dihapus.');
        }

        $error = DB::transaction(function () use ($stock) {
            $product = Product::whereKey($stock->product_id)->lockForUpdate()->firstOrFail();
            $newStock = $product->stock - $stock->quantity;

            if ($newStock < 0) {
                return 'Riwayat tidak dapat dihapus karena stok produk akan menjadi negatif.';
            }

            $product->update(['stock' => $newStock]);
            $stock->delete();

            return null;
        });

        return $error
            ? $back->with('error', $error)
            : $back->with('success', 'Riwayat stok dihapus dan stok produk dikembalikan.');
    }
}
