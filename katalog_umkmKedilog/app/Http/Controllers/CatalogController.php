<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /** Katalog + pencarian + filter kategori (P03, P04). */
    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->filter($request->query('q'), $request->integer('kategori') ?: null)
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /** Detail produk, termasuk kondisi stok habis (P05, P06). */
    public function show(Product $product): View
    {
        return view('catalog.show', [
            'product' => $product->load('category'),
        ]);
    }
}
