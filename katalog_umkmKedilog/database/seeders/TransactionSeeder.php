<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        if (Transaction::exists()) {
            return;
        }

        $contoh = [
            ['Budi', now()->subDays(2), [['Keripik Singkong', 2]]],
            ['Siti', now()->subDay(), [['Brownies Kukus', 1], ['Es Teh Lemon Botol', 3]]],
        ];

        foreach ($contoh as [$customer, $tanggal, $items]) {
            DB::transaction(function () use ($customer, $tanggal, $items) {
                $transaction = Transaction::create([
                    'customer_name' => $customer,
                    'transaction_date' => $tanggal->toDateString(),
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
