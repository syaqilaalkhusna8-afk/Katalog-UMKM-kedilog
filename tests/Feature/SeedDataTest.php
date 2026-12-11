<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Data contoh harus sama dengan mockup Figma (dashboard A02, transaksi A13). */
class SeedDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_data_contoh_sesuai_mockup_figma(): void
    {
        $this->seed();

        $this->assertSame(4, Product::count());
        $this->assertSame(3, Category::count());
        $this->assertSame(50, (int) Product::sum('stock'));
        $this->assertSame(95000, (int) Transaction::sum('total'));
        $this->assertSame(2, Transaction::count());

        $this->assertSame(0, Product::where('name', 'Sambal botol')->value('stock'));
        $this->assertSame(2, Category::where('name', 'Makanan')->first()->products()->count());
    }

    public function test_format_label_sesuai_figma(): void
    {
        $this->seed();

        $transaction = Transaction::orderBy('id')->first();

        $this->assertSame('TRX-001', $transaction->code());
        $this->assertSame('13 Nov 2026', $transaction->dateLabel());
        $this->assertSame('Rp50.000', $transaction->totalRupiah());

        $product = Product::where('name', 'Keripik pisang')->first();

        $this->assertSame('Rp25.000', $product->rupiah());
        $this->assertSame('24 unit', $product->stockLabel());
    }
}
