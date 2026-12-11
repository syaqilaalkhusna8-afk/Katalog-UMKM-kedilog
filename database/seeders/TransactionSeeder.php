<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    /** Dua transaksi contoh dari mockup Figma (total penjualan Rp95.000). */
    public function run(): void
    {
        if (Transaction::exists()) {
            return;
        }

        $contoh = [
            ['Budi', '2026-11-13', [['Keripik pisang', 2]]],
            ['Sari', '2026-11-13', [['Kopi bubuk', 1]]],
        ];

        foreach ($contoh as [$customer, $tanggal, $items]) {
            DB::transaction(function () use ($customer, $tanggal, $items) {
                $transaction = Transaction::create([
                    'customer_name' => $customer,
                    'transaction_date' => $tanggal,
                    'total' => 0,
                ]);

                $total = 0;

                foreach ($items as [$nama, $qty]) {
                    $product = Product::where('name', $nama)->first();

                    if (! $product || $product->stock < $qty) {
                        continue;
                    }

                    $subtotal = $product->price * $qty;
                    $total += $subtotal;

                    $transaction->items()->create([
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $qty);

                    StockMovement::create([
                        'product_id' => $product->id,
                        'type' => 'keluar',
                        'quantity' => -$qty,
                        'balance_after' => $product->fresh()->stock,
                        'note' => 'Transaksi #'.$transaction->id,
                    ]);
                }

                $transaction->update(['total' => $total]);
            });
        }
    }
}
