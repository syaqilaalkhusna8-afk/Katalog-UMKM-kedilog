<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Ringkasan pesanan + pratinjau pesan WhatsApp (P07). */
    public function whatsapp(Product $product): View|RedirectResponse
    {
        if (! $product->isAvailable()) {
            return redirect()
                ->route('catalog.show', $product)
                ->with('error', 'Stok produk habis, pesanan tidak dapat dibuat.');
        }

        $message = "Halo, saya ingin memesan {$product->name} ({$product->rupiah()}). Apakah masih tersedia?";
        $number = preg_replace('/\D/', '', (string) config('services.whatsapp.number'));

        return view('order.whatsapp', [
            'product' => $product,
            'message' => $message,
            'waUrl' => $number ? 'https://wa.me/'.$number.'?text='.rawurlencode($message) : null,
        ]);
    }
}
