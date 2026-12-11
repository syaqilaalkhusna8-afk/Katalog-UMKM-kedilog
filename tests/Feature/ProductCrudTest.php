<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        Storage::fake('public');

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);

        $this->category = Category::create(['name' => 'Makanan']);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'category_id' => $this->category->id,
            'name' => 'Keripik Singkong',
            'price' => 12000,
            'stock' => 5,
            'description' => 'Renyah',
        ], $override);
    }

    public function test_admin_bisa_menambah_produk_dengan_foto_dan_stok_awal_tercatat(): void
    {
        // Membutuhkan ekstensi PHP GD untuk UploadedFile::fake()->image()
        $this->post(route('admin.products.store'), $this->payload([
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::firstWhere('name', 'Keripik Singkong');

        $this->assertNotNull($product);
        Storage::disk('public')->assertExists($product->photo);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'masuk',
            'quantity' => 5,
            'balance_after' => 5,
        ]);
    }

    public function test_validasi_produk(): void
    {
        $this->post(route('admin.products.store'), [])
            ->assertSessionHasErrors(['category_id', 'name', 'price', 'stock']);

        $this->post(route('admin.products.store'), $this->payload(['price' => -1, 'stock' => -2]))
            ->assertSessionHasErrors(['price', 'stock']);
    }

    public function test_ubah_produk_tidak_mengubah_stok(): void
    {
        $product = Product::create($this->payload());

        $this->put(route('admin.products.update', $product), $this->payload([
            'name' => 'Keripik Pedas',
            'stock' => 999,
        ]))->assertRedirect(route('admin.products.index'));

        $product->refresh();

        $this->assertSame('Keripik Pedas', $product->name);
        $this->assertSame(5, $product->stock);
    }

    public function test_produk_tanpa_transaksi_bisa_dihapus(): void
    {
        $product = Product::create($this->payload());

        $this->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_produk_yang_sudah_ada_di_transaksi_tidak_bisa_dihapus(): void
    {
        $product = Product::create($this->payload());
        $transaction = Transaction::create(['transaction_date' => now()->toDateString(), 'total' => 12000]);
        $transaction->items()->create([
            'product_id' => $product->id,
            'quantity' => 1,
            'unit_price' => 12000,
            'subtotal' => 12000,
        ]);

        $this->delete(route('admin.products.destroy', $product))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    }
}
