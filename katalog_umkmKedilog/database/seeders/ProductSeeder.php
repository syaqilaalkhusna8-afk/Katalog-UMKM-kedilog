<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $produk = [
            ['Keripik Singkong', 'Makanan', 12000, 24, 'Keripik singkong renyah rasa original.'],
            ['Brownies Kukus', 'Makanan', 35000, 10, 'Brownies kukus lembut berbahan cokelat asli.'],
            ['Es Teh Lemon Botol', 'Minuman', 8000, 30, 'Teh lemon dingin dalam kemasan botol.'],
            // stok 0 untuk menguji tampilan stok habis (P06)
            ['Tas Anyaman Pandan', 'Kerajinan', 85000, 0, 'Tas anyaman pandan buatan pengrajin lokal.'],
        ];

        foreach ($produk as [$name, $kategori, $price, $stock, $description]) {
            Product::firstOrCreate(
                ['name' => $name],
                [
                    'category_id' => Category::where('name', $kategori)->value('id'),
                    'price' => $price,
                    'stock' => $stock,
                    'description' => $description,
                ]
            );
        }
    }
}
