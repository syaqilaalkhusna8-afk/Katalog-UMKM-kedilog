<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        $admin = User::factory()->create();
        $admin->forceFill(['role' => 'admin'])->save();
        $this->actingAs($admin);
    }

    public function test_admin_bisa_menambah_kategori(): void
    {
        $this->post(route('admin.categories.store'), ['name' => 'Makanan'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Makanan']);
    }

    public function test_nama_kategori_harus_unik(): void
    {
        Category::create(['name' => 'Makanan']);

        $this->post(route('admin.categories.store'), ['name' => 'Makanan'])
            ->assertSessionHasErrors('name');
    }

    public function test_kategori_bisa_diubah_dengan_nama_sendiri(): void
    {
        $category = Category::create(['name' => 'Makanan']);

        $this->put(route('admin.categories.update', $category), ['name' => 'Makanan'])
            ->assertSessionHasNoErrors();

        $this->put(route('admin.categories.update', $category), ['name' => 'Camilan'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['id' => $category->id, 'name' => 'Camilan']);
    }

    public function test_kategori_yang_dipakai_produk_tidak_bisa_dihapus(): void
    {
        $category = Category::create(['name' => 'Makanan']);
        Product::create(['category_id' => $category->id, 'name' => 'Keripik', 'price' => 10000, 'stock' => 5]);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_kategori_kosong_bisa_dihapus(): void
    {
        $category = Category::create(['name' => 'Kerajinan']);

        $this->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
