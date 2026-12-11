<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::count(),
            'totalKategori' => Category::count(),
            'totalStok' => (int) Product::sum('stock'),
            'totalPenjualan' => (int) Transaction::sum('total'),
            'stokHabis' => Product::where('stock', 0)->orderBy('name')->pluck('name'),
        ]);
    }
}
