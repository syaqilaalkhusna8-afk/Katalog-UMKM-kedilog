<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(private TransactionService $service) {}

    /** Daftar transaksi (A13), bisa dicari lewat nomor (TRX-001) atau nama pelanggan. */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $query = Transaction::query()
            ->when($search !== '', function ($q) use ($search) {
                $number = (int) preg_replace('/\D/', '', $search);

                $q->where(function ($q) use ($search, $number) {
                    $q->where('customer_name', 'like', '%'.$search.'%');

                    if ($number > 0 && stripos($search, 'trx') !== false || ctype_digit($search)) {
                        $q->orWhere('id', $number);
                    }
                });
            });

        return view('admin.transactions.index', [
            'transactions' => (clone $query)->latest('transaction_date')->latest('id')->paginate(10)->withQueryString(),
            'totalPenjualan' => (int) (clone $query)->sum('total'),
        ]);
    }

    /** Form catat transaksi (A14). */
    public function create(): View
    {
        return view('admin.transactions.create', [
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $transaction = $this->service->create($request->validated());

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil dicatat dan stok diperbarui.');
    }

    /** Detail transaksi (A15). */
    public function show(Transaction $transaction): View
    {
        return view('admin.transactions.show', [
            'transaction' => $transaction->load('items.product'),
        ]);
    }

    /** Form ubah transaksi (A16). */
    public function edit(Transaction $transaction): View
    {
        return view('admin.transactions.edit', [
            'transaction' => $transaction->load('items'),
            'products' => Product::orderBy('name')->get(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->service->update($transaction, $request->validated());

        return redirect()
            ->route('admin.transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diubah dan stok dihitung ulang.');
    }

    /** Hapus transaksi (A17): stok dikembalikan. */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        $this->service->delete($transaction);

        return redirect()
            ->route('admin.transactions.index')
            ->with('success', 'Transaksi dihapus dan stok dikembalikan.');
    }
}
