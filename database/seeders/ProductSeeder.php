<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Data contoh sama dengan mockup Figma. Stok awal Keripik pisang dan Kopi bubuk
     * lebih besar 2 dan 1 unit karena TransactionSeeder mengurangi stok sehingga
     * stok akhir menjadi 24 dan 18 seperti di desain (total stok 50 unit).
     */
    public function run(): void
    {
        $produk = [
            ['Keripik pisang', 'Makanan', 25000, 26, 'Keripik pisang renyah buatan pelaku UMKM lokal.'],
            ['Kopi bubuk', 'Minuman', 45000, 19, 'Kopi bubuk lokal, digiling segar dalam kemasan.'],
            ['Tas anyaman', 'Kerajinan', 85000, 8, 'Tas anyaman tangan dari bahan alami.'],
            ['Sambal botol', 'Makanan', 30000, 0, 'Sambal botol pedas khas rumahan.'],
        ];

        foreach ($produk as [$name, $kategori, $price, $stock, $description]) {
            $product = Product::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => Category::where('name', $kategori)->value('id'),
                    'price' => $price,
                    'stock' => $stock,
                    'unit' => 'unit',
                    'description' => $description,
                ]
            );

            if ($product->wasRecentlyCreated && $stock > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'type' => 'masuk',
                    'quantity' => $stock,
                    'balance_after' => $stock,
                    'note' => 'Stok awal',
                ]);
            }
        }
    }
}
