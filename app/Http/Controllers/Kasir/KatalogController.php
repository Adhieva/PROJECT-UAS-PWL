<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Layanan;
use App\Models\Produk;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $q   = $request->input('q', '');
        $tab = $request->input('tab') === 's' ? 's' : 'p';

        $products = Produk::with('category')
            ->when($q, fn ($x) => $x->where('nama_produk', 'like', "%{$q}%"))
            ->orderBy('nama_produk')
            ->get();

        $services = Layanan::when($q, fn ($x) => $x->where('nama_layanan', 'like', "%{$q}%"))
            ->orderBy('nama_layanan')
            ->get();

        $cart = Keranjang::where('user_id', auth()->id())->get();

        return view('kasir.katalog', [
            'q'         => $q,
            'tab'       => $tab,
            'products'  => $products,
            'services'  => $services,
            'cartCount' => $cart->sum('qty'),
            'cartTotal' => $cart->sum(fn ($i) => $i->harga * $i->qty),
        ]);
    }
}
